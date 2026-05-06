@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-primary-900 mb-2">Dashboard</h1>
    <p class="text-gray-500">Selamat datang di sistem manajemen Sweet Cake</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="card-hover bg-white p-6 rounded-2xl shadow-card border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Total Produk</p>
                <h3 class="text-4xl font-bold text-primary-900">{{ $totalProducts }}</h3>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                <i class="fa-solid fa-cake-candles text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="card-hover bg-white p-6 rounded-2xl shadow-card border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Stok Menipis</p>
                <h3 class="text-4xl font-bold text-danger-600">{{ $lowStock }}</h3>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-danger-500 to-danger-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="card-hover bg-white p-6 rounded-2xl shadow-card border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 mb-1">Penjualan Hari Ini</p>
                <h3 class="text-4xl font-bold text-success-600">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-success-500 to-success-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                <i class="fa-solid fa-money-bill-wave text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Chart Penjualan 7 Hari -->
    <div class="bg-white p-6 rounded-2xl shadow-card border border-gray-100">
        <h3 class="text-lg font-semibold text-primary-900 mb-4">Penjualan 7 Hari Terakhir</h3>
        <canvas id="salesChart"></canvas>
    </div>

    <!-- Chart Top Produk -->
    <div class="bg-white p-6 rounded-2xl shadow-card border border-gray-100">
        <h3 class="text-lg font-semibold text-primary-900 mb-4">Top 5 Kue Terlaris</h3>
        <canvas id="topProductsChart"></canvas>
    </div>
</div>

<!-- Chart Kategori -->
<div class="bg-white p-6 rounded-2xl shadow-card border border-gray-100 mb-8">
    <h3 class="text-lg font-semibold text-primary-900 mb-4">Produk per Kategori</h3>
    <div class="h-64">
        <canvas id="categoryChart"></canvas>
    </div>
</div>

<!-- Recent Sales -->
<div class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
        <h3 class="text-lg font-semibold text-primary-900">Riwayat Penjualan Terakhir</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-primary-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Kue</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Qty</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-primary-700 uppercase">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentSales as $sale)
                <tr class="hover:bg-primary-50 transition">
                    <td class="px-6 py-4 font-medium text-primary-900">{{ $sale->product->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $sale->quantity }} pcs</td>
                    <td class="px-6 py-4 font-semibold text-success-600">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-gray-500 text-sm">{{ $sale->sale_date->format('d M Y, H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                        <i class="fa-solid fa-inbox text-4xl mb-2"></i>
                        <p>Belum ada data penjualan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart 1: Penjualan 7 Hari
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($labels7Days) !!},
        datasets: [{
            label: 'Penjualan (Rp)',
            data: {!! json_encode($salesLast7Days) !!},
            borderColor: '#D48C66',
            backgroundColor: 'rgba(212, 140, 102, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Chart 2: Top Produk
const topCtx = document.getElementById('topProductsChart').getContext('2d');
new Chart(topCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($topProductLabels) !!},
        datasets: [{
            label: 'Qty Terjual',
            data: {!! json_encode($topProductData) !!},
            backgroundColor: ['#D48C66', '#B8734F', '#9C5A3A', '#FFB380', '#FF9550']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Chart 3: Kategori
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($categoryLabels) !!},
        datasets: [{
            data: {!! json_encode($categoryCounts) !!},
            backgroundColor: ['#D48C66', '#E91E63', '#2E7D32', '#1565C0', '#FF9800', '#9C27B0']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'right' } }
    }
});
</script>
@endsection