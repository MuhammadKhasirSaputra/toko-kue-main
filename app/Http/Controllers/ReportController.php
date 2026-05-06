<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function daily(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $calMonthStr = $request->get('cal_month', Carbon::parse($date)->format('Y-m'));
        $calMonth    = Carbon::createFromFormat('Y-m', $calMonthStr)->startOfMonth();

        $calPrevMonth = $calMonth->copy()->subMonth();
        $calNextMonth = $calMonth->copy()->addMonth();

        // Transaksi pada $date
        $sales = Sale::with('product')
            ->whereDate('created_at', $date)
            ->orderBy('created_at')
            ->get();

        $totalRevenue      = $sales->sum('total_price');
        $totalTransactions = $sales->count();
        $totalItems        = $sales->sum('quantity');

        // Produk terlaris hari ini (top 5)
        $topProducts = Sale::selectRaw('
                sales.product_id,
                products.name as product_name,
                SUM(sales.quantity)    as total_qty,
                SUM(sales.total_price) as total_revenue
            ')
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->whereDate('sales.created_at', $date)
            ->groupBy('sales.product_id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Grafik per jam
        $hourlyData = [];
        foreach ($sales as $sale) {
            $hour = (int) Carbon::parse($sale->created_at)->format('G');
            $hourlyData[$hour] = ($hourlyData[$hour] ?? 0) + $sale->total_price;
        }

        // ✅ FIX: pakai DATE(created_at) di GROUP BY, bukan created_at langsung
        // Kompatibel dengan MySQL strict mode (ONLY_FULL_GROUP_BY)
        $datesWithData = Sale::selectRaw('DATE(created_at) as sale_date, COUNT(*) as total')
            ->whereYear('created_at', $calMonth->year)
            ->whereMonth('created_at', $calMonth->month)
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'sale_date')
            ->toArray();

        return view('reports.daily', compact(
            'date',
            'sales',
            'totalRevenue',
            'totalTransactions',
            'totalItems',
            'topProducts',
            'hourlyData',
            'calMonth',
            'calPrevMonth',
            'calNextMonth',
            'datesWithData'
        ));
    }
}