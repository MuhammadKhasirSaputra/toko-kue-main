<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<=', 5)->count();
        $todaySales = Sale::whereDate('sale_date', Carbon::today())->sum('total_price');
        $recentSales = Sale::with('product')->latest()->take(5)->get();

        // Chart 1: Penjualan 7 Hari Terakhir
        $salesLast7Days = [];
        $labels7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels7Days[] = $date->format('d M');
            $salesLast7Days[] = Sale::whereDate('sale_date', $date)->sum('total_price');
        }

        // Chart 2: Top 5 Kue Terlaris
        $topProducts = Sale::selectRaw('product_id, SUM(quantity) as total_qty')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('product')
            ->get();
        
        $topProductLabels = $topProducts->pluck('product.name')->toArray();
        $topProductData = $topProducts->pluck('total_qty')->toArray();

                // Chart 3: Produk per Kategori
        $categoryData = Category::withCount('products')->get();
        $categoryLabels = $categoryData->pluck('name')->toArray();
        $categoryCounts = $categoryData->pluck('products_count')->toArray();

        return view('dashboard', compact(
            'totalProducts', 'lowStock', 'todaySales', 'recentSales',
            'labels7Days', 'salesLast7Days',
            'topProductLabels', 'topProductData',
            'categoryLabels', 'categoryCounts'
        ));

    }
}