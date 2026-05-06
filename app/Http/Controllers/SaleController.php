<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Exports\SaleExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class SaleController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');
    }

    public function index()
    {
        $products = Product::where('stock', '>', 0)->get();
        $recent   = Sale::with('product')->latest()->take(10)->get();
        $sales    = Sale::with('product')
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('sales.index', compact('products', 'recent', 'sales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:1|max:999',
            'customer_name'  => 'nullable|string|max:100',
            'payment_method' => 'required|in:cash,midtrans',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // ✅ Cek stok sebelum proses apapun
        if ($validated['quantity'] > $product->stock) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Stok tidak mencukupi. Stok tersisa: ' . $product->stock,
            ], 422);
        }

        $total = $product->price * $validated['quantity'];

        // ===== CASH =====
        if ($validated['payment_method'] === 'cash') {
            $sale = Sale::create([
                'product_id'     => $product->id,
                'quantity'       => $validated['quantity'],
                'total_price'    => $total,
                'customer_name'  => $validated['customer_name'] ?? null,
                'payment_method' => 'cash',
                'payment_status' => 'cash',
                'sale_date'      => now(),
            ]);

            // ✅ KURANGI STOK setelah transaksi cash berhasil disimpan
            $product->decrement('stock', $validated['quantity']);

            return response()->json([
                'status'  => 'success',
                'method'  => 'cash',
                'sale_id' => $sale->id,
            ]);
        }

        // ===== MIDTRANS =====
        $orderId = 'SC-' . time() . '-' . Auth::id();

        $sale = Sale::create([
            'product_id'        => $product->id,
            'quantity'          => $validated['quantity'],
            'total_price'       => $total,
            'customer_name'     => $validated['customer_name'] ?? null,
            'payment_method'    => 'midtrans',
            'payment_status'    => 'pending',
            'sale_date'         => now(),
            'midtrans_order_id' => $orderId,
        ]);

        // ⚠️ Stok Midtrans BELUM dikurangi di sini
        // Stok dikurangi setelah pembayaran berhasil (di callback atau updatePaymentStatus)

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $total,
            ],
            'item_details' => [[
                'id'       => $product->id,
                'price'    => $product->price,
                'quantity' => $validated['quantity'],
                'name'     => $product->name,
            ]],
            'customer_details' => [
                'first_name' => $validated['customer_name'] ?? 'Pelanggan',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            $sale->update(['snap_token' => $snapToken]);

            return response()->json([
                'status'     => 'success',
                'method'     => 'midtrans',
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
                'sale_id'    => $sale->id,
            ]);
        } catch (\Exception $e) {
            $sale->delete();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Midtrans server-to-server callback
     */
    public function callback(Request $request)
    {
        try {
            $notification = new Notification();
            $orderId      = $notification->order_id;
            $txStatus     = $notification->transaction_status;
            $paymentType  = $notification->payment_type;
            $fraudStatus  = $notification->fraud_status;

            $sale = Sale::where('midtrans_order_id', $orderId)->first();
            if (!$sale) return response()->json(['message' => 'Not found'], 404);

            if ($txStatus == 'capture') {
                $isPaid = ($fraudStatus == 'accept');
                $sale->payment_status = $isPaid ? 'paid' : 'failed';
            } elseif ($txStatus == 'settlement') {
                $sale->payment_status = 'paid';
            } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'])) {
                $sale->payment_status = 'failed';
            } else {
                $sale->payment_status = 'pending';
            }

            $sale->payment_method = $paymentType ?? 'midtrans';
            $sale->save();

            // ✅ Kurangi stok jika pembayaran berhasil
            if ($sale->payment_status === 'paid') {
                $product = $sale->product;
                if ($product && $product->stock >= $sale->quantity) {
                    $product->decrement('stock', $sale->quantity);
                }
            }

            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * Update status dari frontend setelah Snap popup selesai
     */
    public function updatePaymentStatus(Request $request)
    {
        $sale = Sale::where('midtrans_order_id', $request->order_id)->first();
        if (!$sale) return response()->json(['status' => 'error'], 404);

        $status     = $request->transaction_status;
        $wasPending = $sale->payment_status === 'pending';

        if (in_array($status, ['capture', 'settlement'])) {
            $sale->payment_status = 'paid';
        } elseif (in_array($status, ['cancel', 'deny', 'expire'])) {
            $sale->payment_status = 'failed';
        }

        $sale->save();

        // ✅ Kurangi stok hanya jika baru saja berhasil (dari pending → paid)
        if ($wasPending && $sale->payment_status === 'paid') {
            $product = $sale->product;
            if ($product && $product->stock >= $sale->quantity) {
                $product->decrement('stock', $sale->quantity);
            }
        }

        return response()->json(['status' => 'success', 'sale_id' => $sale->id]);
    }

    public function exportExcel()
    {
        return Excel::download(new SaleExport, 'riwayat-penjualan-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $sales = Sale::with('product')->orderBy('created_at', 'desc')->get();
        $pdf   = Pdf::loadView('sales.pdf', compact('sales'));
        return $pdf->download('riwayat-penjualan-' . date('Y-m-d') . '.pdf');
    }

    public function receipt(Sale $sale)
    {
        $sale->load('product');
        $items = null;
        try {
            if (method_exists($sale, 'saleItems')) {
                $items = $sale->saleItems()->with('product')->get();
            }
        } catch (\Exception $e) {
            $items = null;
        }
        return view('sales.receipt', compact('sale', 'items'));
    }
}