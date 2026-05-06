@extends('layouts.app')
@section('page-title', 'Laporan Harian')

@section('content')

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary-900">📊 Laporan Harian</h1>
        <p class="text-gray-500 text-sm mt-1">
            {{ \Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </p>
    </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan</span>
            <div class="w-9 h-9 rounded-xl bg-success-50 flex items-center justify-center">
                <i class="fa-solid fa-sack-dollar text-success-600 text-sm"></i>
            </div>
        </div>
        <div>
            <p class="text-2xl font-bold text-primary-900 leading-none">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Total hari ini</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Transaksi</span>
            <div class="w-9 h-9 rounded-xl bg-primary-50 flex items-center justify-center">
                <i class="fa-solid fa-receipt text-primary-500 text-sm"></i>
            </div>
        </div>
        <div>
            <p class="text-2xl font-bold text-primary-900 leading-none">{{ $totalTransactions }}</p>
            <p class="text-xs text-gray-400 mt-1">Total transaksi</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Rata-rata</span>
            <div class="w-9 h-9 rounded-xl bg-warning-50 flex items-center justify-center">
                <i class="fa-solid fa-chart-line text-warning-600 text-sm"></i>
            </div>
        </div>
        <div>
            <p class="text-2xl font-bold text-primary-900 leading-none">
                Rp {{ $totalTransactions > 0 ? number_format($totalRevenue / $totalTransactions, 0, ',', '.') : 0 }}
            </p>
            <p class="text-xs text-gray-400 mt-1">Per transaksi</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Item Terjual</span>
            <div class="w-9 h-9 rounded-xl bg-danger-50 flex items-center justify-center">
                <i class="fa-solid fa-cake-candles text-danger-500 text-sm"></i>
            </div>
        </div>
        <div>
            <p class="text-2xl font-bold text-primary-900 leading-none">{{ $totalItems }}</p>
            <p class="text-xs text-gray-400 mt-1">Total item</p>
        </div>
    </div>

</div>

{{-- ===== MAIN GRID: Grafik + Kalender + Produk Terlaris ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Grafik Per Jam --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-primary-900 flex items-center gap-2">
                <i class="fa-solid fa-chart-column text-primary-400"></i>
                Penjualan per Jam
            </h3>
            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</span>
        </div>
        @if($totalTransactions > 0)
            <div class="relative" style="height: 220px;">
                <canvas id="chartHourly"></canvas>
            </div>
        @else
            <div class="flex flex-col items-center justify-center h-48 text-gray-300">
                <i class="fa-solid fa-chart-column text-5xl mb-3 opacity-30"></i>
                <p class="text-sm text-gray-400">Belum ada transaksi pada tanggal ini</p>
            </div>
        @endif
    </div>

    {{-- Kolom kanan: Mini Kalender + Produk Terlaris --}}
    <div class="flex flex-col gap-4">

        {{-- ===== MINI KALENDER ===== --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5">
            {{-- Header navigasi bulan --}}
            <div class="flex items-center justify-between mb-3">
                <a href="{{ route('report.daily', ['date' => $calPrevMonth->format('Y-m-01'), 'cal_month' => $calPrevMonth->format('Y-m')]) }}"
                   class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition text-sm">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <span class="text-sm font-semibold text-primary-900">
                    {{ $calMonth->locale('id')->isoFormat('MMMM Y') }}
                </span>
                <a href="{{ route('report.daily', ['date' => $calNextMonth->format('Y-m-01'), 'cal_month' => $calNextMonth->format('Y-m')]) }}"
                   class="w-7 h-7 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 transition text-sm">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            {{-- Label hari --}}
            <div class="grid grid-cols-7 mb-1">
                @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                    <div class="text-center text-[10px] font-semibold text-gray-400 py-1">{{ $d }}</div>
                @endforeach
            </div>

            {{-- Grid tanggal --}}
            @php
                $startDay    = $calMonth->copy()->startOfMonth()->dayOfWeek;
                $daysInMonth = $calMonth->daysInMonth;
                $today       = now()->format('Y-m-d');
            @endphp

            <div class="grid grid-cols-7 gap-y-0.5">
                {{-- Padding hari kosong --}}
                @for($i = 0; $i < $startDay; $i++)
                    <div></div>
                @endfor

                {{-- Hari-hari --}}
                @for($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $dateKey  = $calMonth->copy()->day($d)->format('Y-m-d');
                        $isToday  = $dateKey === $today;
                        $isActive = $dateKey === $date;
                        $hasData  = isset($datesWithData[$dateKey]) && $datesWithData[$dateKey] > 0;
                        $isFuture = $dateKey > $today;
                    @endphp
                    @if($isFuture)
                        <div class="relative flex flex-col items-center py-1">
                            <span class="text-[11px] text-gray-300">{{ $d }}</span>
                        </div>
                    @else
                        <a href="{{ route('report.daily', ['date' => $dateKey, 'cal_month' => $calMonth->format('Y-m')]) }}"
                           class="relative flex flex-col items-center py-1 rounded-lg transition
                                  {{ $isActive ? 'bg-primary-500' : ($isToday ? 'bg-primary-100' : 'hover:bg-gray-100') }}">
                            <span class="text-[11px] font-medium
                                         {{ $isActive ? 'text-white' : ($isToday ? 'text-primary-700' : 'text-gray-700') }}">
                                {{ $d }}
                            </span>
                            {{-- Titik tanda ada transaksi --}}
                            @if($hasData && !$isActive)
                                <span class="absolute bottom-0.5 w-1 h-1 rounded-full bg-primary-400"></span>
                            @elseif($hasData && $isActive)
                                <span class="absolute bottom-0.5 w-1 h-1 rounded-full bg-white opacity-80"></span>
                            @endif
                        </a>
                    @endif
                @endfor
            </div>

            {{-- Legenda --}}
            <div class="flex gap-3 mt-3 pt-3 border-t border-gray-100">
                <div class="flex items-center gap-1.5 text-[10px] text-gray-400">
                    <span class="w-2 h-2 rounded-full bg-primary-400 inline-block"></span> Ada transaksi
                </div>
                <div class="flex items-center gap-1.5 text-[10px] text-gray-400">
                    <span class="w-4 h-4 rounded-md bg-primary-500 inline-block"></span> Dipilih
                </div>
            </div>
        </div>

        {{-- Produk Terlaris --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-5 flex-1">
            <h3 class="font-semibold text-primary-900 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-trophy text-warning-400"></i>
                Produk Terlaris
            </h3>
            @if($topProducts->count() > 0)
                <div class="space-y-3">
                    @foreach($topProducts as $i => $p)
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $i === 0 ? 'bg-warning-100 text-warning-700' : ($i === 1 ? 'bg-gray-100 text-gray-600' : ($i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-50 text-gray-400')) }}">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-primary-900 truncate">{{ $p->product_name }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                @php $pct = $topProducts->first()->total_qty > 0 ? ($p->total_qty / $topProducts->first()->total_qty) * 100 : 0; @endphp
                                <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $i === 0 ? 'bg-warning-400' : 'bg-primary-300' }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-gray-400 flex-shrink-0">{{ $p->total_qty }} pcs</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-24 text-gray-300">
                    <i class="fa-solid fa-trophy text-3xl mb-2 opacity-30"></i>
                    <p class="text-sm text-gray-400">Belum ada data</p>
                </div>
            @endif
        </div>

    </div>
</div>

{{-- ===== TABEL TRANSAKSI ===== --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
        <h3 class="font-semibold text-primary-900">Detail Transaksi</h3>
        <span class="text-xs text-gray-400">{{ $sales->count() }} transaksi</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-primary-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-primary-700 uppercase tracking-wide">Waktu</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-primary-700 uppercase tracking-wide">Pelanggan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-primary-700 uppercase tracking-wide">Produk</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-primary-700 uppercase tracking-wide">Qty</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-primary-700 uppercase tracking-wide">Total</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-primary-700 uppercase tracking-wide">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sales as $s)
                <tr class="hover:bg-primary-50 transition">
                    <td class="px-5 py-3 text-sm text-gray-500 font-mono">{{ $s->created_at->format('H:i') }}</td>
                    <td class="px-5 py-3 text-sm">
                        @if($s->customer_name)
                            <span class="font-medium text-gray-800">{{ $s->customer_name }}</span>
                        @else
                            <span class="text-gray-400 italic text-xs">Umum</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-sm font-medium text-primary-800">{{ $s->product->name }}</td>
                    <td class="px-5 py-3 text-sm text-center">
                        <span class="inline-block bg-gray-100 text-gray-700 text-xs font-semibold px-2 py-0.5 rounded-lg">× {{ $s->quantity }}</span>
                    </td>
                    <td class="px-5 py-3 text-sm font-bold text-success-600 text-right">
                        Rp {{ number_format($s->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('sales.receipt', $s) }}" target="_blank"
                           title="Cetak Struk"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-500 hover:text-orange-700 transition">
                            <i class="fa-solid fa-receipt text-sm"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-chart-column text-3xl block mb-2 opacity-30"></i>
                        <p class="text-sm">Belum ada transaksi pada tanggal ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($sales->count() > 0)
            <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                <tr>
                    <td colspan="3" class="px-5 py-3 text-sm font-semibold text-gray-600">Total</td>
                    <td class="px-5 py-3 text-sm font-bold text-center text-primary-700">{{ $totalItems }}</td>
                    <td class="px-5 py-3 text-sm font-bold text-right text-success-600">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($totalTransactions > 0)
const hourlyData = @json($hourlyData);
const labels = Array.from({length: 24}, (_, i) => i.toString().padStart(2,'0') + ':00');
const values = Array.from({length: 24}, (_, i) => hourlyData[i] ?? 0);

new Chart(document.getElementById('chartHourly').getContext('2d'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: values,
            backgroundColor: values.map(v => v > 0 ? 'rgba(212, 140, 102, 0.85)' : 'rgba(229,231,235,0.6)'),
            borderColor:     values.map(v => v > 0 ? 'rgba(184, 115, 79, 1)'    : 'rgba(209,213,219,0.8)'),
            borderWidth: 1,
            borderRadius: 5,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                    title: ctx => 'Jam ' + ctx[0].label,
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: {
                    font: { size: 10 },
                    callback: (val, i) => (i % 2 === 0) ? labels[i] : '',
                }
            },
            y: {
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: {
                    font: { size: 10 },
                    callback: val => val >= 1000000
                        ? 'Rp ' + (val/1000000).toFixed(1) + 'jt'
                        : val >= 1000
                        ? 'Rp ' + (val/1000).toFixed(0) + 'rb'
                        : 'Rp ' + val,
                }
            }
        }
    }
});
@endif
</script>

@endsection