@extends('layouts.app')

@section('page-title', 'Penjualan')

@section('content')

<style>
.method-label-wrap { display: block; cursor: pointer; }
.method-card {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 14px 8px; border-radius: 12px;
    border: 2px solid #e5e7eb; background: #f9fafb;
    transition: all 0.15s ease; gap: 4px;
}
.status-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 8px; border-radius: 999px;
    font-size: 0.65rem; font-weight: 700; text-transform: uppercase;
}
.status-paid    { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.status-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.status-failed  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
.status-cash    { background: #FFF5F0; color: #B8734F; border: 1px solid #E8D5C5; }
</style>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-primary-900">Catat Penjualan</h1>
        <p class="text-gray-400 text-sm mt-1">Input transaksi penjualan baru</p>
    </div>
    @if(auth()->user()->role === 'admin')
    <div class="flex gap-2">
        <a href="{{ route('export.sales.pdf') }}" class="flex items-center gap-1.5 text-sm font-semibold text-white bg-danger-600 hover:bg-danger-500 px-4 py-2 rounded-xl transition-colors shadow-sm">
            <i class="fa-solid fa-file-pdf"></i> PDF
        </a>
        <a href="{{ route('export.sales') }}" class="flex items-center gap-1.5 text-sm font-semibold text-white bg-success-600 hover:bg-success-500 px-4 py-2 rounded-xl transition-colors shadow-sm">
            <i class="fa-solid fa-file-excel"></i> Excel
        </a>
    </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ===== FORM ===== --}}
    <div class="bg-white rounded-2xl shadow-card border border-secondary-100 p-6">
        <h2 class="text-base font-bold text-primary-900 mb-5 flex items-center gap-2">
            <i class="fa-solid fa-cart-shopping text-primary-500"></i>
            Form Transaksi
        </h2>

        <div id="alert-error" style="display:none" class="mb-4 bg-danger-50 border border-red-200 text-danger-600 rounded-xl px-4 py-3 text-sm">
            <i class="fa-solid fa-circle-exclamation mr-1"></i>
            <span id="alert-error-msg"></span>
        </div>

        <div class="space-y-4">
            {{-- Produk --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Kue</label>
                <select id="productSelect" class="w-full border border-secondary-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                            {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Nama Pelanggan --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Pelanggan</label>
                <input type="text" id="customerName" placeholder="Opsional"
                    class="w-full border border-secondary-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
            </div>

            {{-- Qty --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jumlah (Qty)</label>
                <input type="number" id="quantity" min="1" max="999" placeholder="0"
                    class="w-full border border-secondary-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white">
            </div>

            {{-- Metode Pembayaran --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                <div class="grid grid-cols-2 gap-3">
                    {{-- CASH --}}
                    <div id="cardCash" onclick="pilihMetode('cash')"
                        style="display:flex; flex-direction:column; align-items:center; padding:14px 8px; border-radius:12px; cursor:pointer; border:2px solid #B8734F; background:#FFF5F0; box-shadow:0 0 0 3px rgba(184,115,79,0.15); gap:4px; transition:all 0.15s;">
                        <span style="font-size:1.6rem">💵</span>
                        <span style="font-size:0.8rem; font-weight:700; color:#B8734F;">Cash</span>
                        <span style="font-size:0.7rem; color:#9C5A3A;">Bayar langsung</span>
                    </div>
                    {{-- MIDTRANS --}}
                    <div id="cardMidtrans" onclick="pilihMetode('midtrans')"
                        style="display:flex; flex-direction:column; align-items:center; padding:14px 8px; border-radius:12px; cursor:pointer; border:2px solid #e5e7eb; background:#f9fafb; gap:4px; transition:all 0.15s;">
                        <span style="font-size:1.6rem">📲</span>
                        <span style="font-size:0.8rem; font-weight:700; color:#4A2C17;">Midtrans</span>
                        <span style="font-size:0.7rem; color:#9C5A3A;">QRIS, Transfer, Kartu</span>
                    </div>
                </div>
            </div>

            {{-- Total --}}
            <div class="bg-secondary-50 border border-secondary-200 rounded-xl px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-600">Total Harga:</span>
                <span id="total-display" class="text-lg font-bold text-primary-600">Rp 0</span>
            </div>

            {{-- Tombol --}}
            <button id="payBtn" onclick="prosesTransaksi()"
                class="w-full bg-primary-500 hover:bg-primary-600 text-white font-bold py-3 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                <i class="fa-solid fa-check" id="payIcon"></i>
                <span id="payLabel">Simpan Transaksi</span>
            </button>
        </div>
    </div>

    {{-- ===== RIWAYAT ===== --}}
    <div class="bg-white rounded-2xl shadow-card border border-secondary-100 overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-secondary-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-primary-900">Riwayat Transaksi</h2>
            <span class="text-xs text-gray-400">{{ $sales->count() }} transaksi hari ini</span>
        </div>

        <div class="overflow-y-auto flex-1" style="max-height:520px">
            <table class="w-full">
                <thead class="sticky top-0 bg-secondary-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-left">Kue</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">QTY</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-left">Total</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-left">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-secondary-100">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-secondary-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $sale->customer_name ?: 'Umum' }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-primary-900">{{ $sale->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-secondary-100 text-primary-700 text-xs font-semibold">× {{ $sale->quantity }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm font-bold text-success-600">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @php $status = $sale->payment_status ?? 'cash'; @endphp
                            @if($status === 'paid')
                                <span class="status-badge status-paid"><i class="fa-solid fa-check"></i> Lunas</span>
                            @elseif($status === 'cash')
                                <span class="status-badge status-cash"><i class="fa-solid fa-coins"></i> Cash</span>
                            @elseif($status === 'failed')
                                <span class="status-badge status-failed"><i class="fa-solid fa-xmark"></i> Gagal</span>
                            @else
                                <span class="status-badge status-pending"><i class="fa-solid fa-clock"></i> Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(in_array($sale->payment_status ?? 'cash', ['paid', 'cash']))
                                <a href="{{ route('sales.receipt', $sale->id) }}" target="_blank"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-primary-50 hover:bg-primary-100 border border-primary-200 text-primary-600 transition-colors text-sm"
                                    title="Cetak Struk">🧾</a>
                            @else
                                <span class="text-gray-300 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <i class="fa-solid fa-receipt text-3xl mb-2 block"></i>
                            <p class="text-sm">Belum ada transaksi hari ini</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->count() > 0)
        <div class="px-6 py-3 bg-secondary-50 border-t border-secondary-100 flex justify-end">
            <div class="text-sm">
                <span class="text-gray-500">Total terkumpul hari ini:</span>
                <span class="ml-2 font-bold text-primary-900">
                    Rp {{ number_format($sales->whereIn('payment_status', ['paid','cash'])->sum('total_price'), 0, ',', '.') }}
                </span>
            </div>
        </div>
        @endif
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
var activeMethod = 'cash';
var CSRF_TOKEN   = '{{ csrf_token() }}';
var STORE_URL    = '{{ route("sales.store") }}';
var UPDATE_URL   = '{{ route("sales.payment.status") }}';

function pilihMetode(method) {
    activeMethod = method;

    var cardCash     = document.getElementById('cardCash');
    var cardMidtrans = document.getElementById('cardMidtrans');
    var payIcon      = document.getElementById('payIcon');
    var payLabel     = document.getElementById('payLabel');

    if (method === 'cash') {
        cardCash.style.border      = '2px solid #B8734F';
        cardCash.style.background  = '#FFF5F0';
        cardCash.style.boxShadow   = '0 0 0 3px rgba(184,115,79,0.15)';
        cardMidtrans.style.border     = '2px solid #e5e7eb';
        cardMidtrans.style.background = '#f9fafb';
        cardMidtrans.style.boxShadow  = 'none';
        payIcon.className  = 'fa-solid fa-check';
        payLabel.textContent = 'Simpan Transaksi';
    } else {
        cardMidtrans.style.border     = '2px solid #B8734F';
        cardMidtrans.style.background = '#FFF5F0';
        cardMidtrans.style.boxShadow  = '0 0 0 3px rgba(184,115,79,0.15)';
        cardCash.style.border      = '2px solid #e5e7eb';
        cardCash.style.background  = '#f9fafb';
        cardCash.style.boxShadow   = 'none';
        payIcon.className  = 'fa-solid fa-credit-card';
        payLabel.textContent = 'Bayar via Midtrans';
    }
}

// Preview harga
document.getElementById('productSelect').addEventListener('change', hitungTotal);
document.getElementById('quantity').addEventListener('input', hitungTotal);

function hitungTotal() {
    var sel   = document.getElementById('productSelect');
    var price = parseFloat(sel.options[sel.selectedIndex].dataset.price) || 0;
    var qty   = parseInt(document.getElementById('quantity').value) || 0;
    document.getElementById('total-display').textContent = 'Rp ' + (price * qty).toLocaleString('id-ID');
}

function prosesTransaksi() {
    var productId    = document.getElementById('productSelect').value;
    var qty          = document.getElementById('quantity').value;
    var customerName = document.getElementById('customerName').value;
    var errDiv       = document.getElementById('alert-error');
    var errMsg       = document.getElementById('alert-error-msg');

    if (!productId) { errMsg.textContent = 'Pilih produk terlebih dahulu!'; errDiv.style.display = 'block'; return; }
    if (!qty || qty < 1) { errMsg.textContent = 'Masukkan jumlah yang valid!'; errDiv.style.display = 'block'; return; }
    errDiv.style.display = 'none';

    var btn = document.getElementById('payBtn');
    btn.disabled = true;
    document.getElementById('payLabel').textContent = 'Memproses...';
    document.getElementById('payIcon').className = 'fa-solid fa-spinner fa-spin';

    fetch(STORE_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        body: JSON.stringify({ product_id: productId, quantity: qty, customer_name: customerName, payment_method: activeMethod })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.status !== 'success') throw new Error(data.message || 'Gagal');

        if (activeMethod === 'cash') {
            location.reload();
        } else {
            snap.pay(data.snap_token, {
                onSuccess: function(result) {
                    fetch(UPDATE_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                        body: JSON.stringify({ order_id: data.order_id, transaction_status: 'settlement' })
                    }).then(function() { location.reload(); });
                },
                onPending: function() { location.reload(); },
                onError: function() {
                    fetch(UPDATE_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                        body: JSON.stringify({ order_id: data.order_id, transaction_status: 'cancel' })
                    }).then(function() { location.reload(); });
                },
                onClose: function() { btn.disabled = false; pilihMetode(activeMethod); }
            });
        }
    })
    .catch(function(err) {
        errMsg.textContent = err.message;
        errDiv.style.display = 'block';
        btn.disabled = false;
        pilihMetode(activeMethod);
    });
}
</script>

@endsection