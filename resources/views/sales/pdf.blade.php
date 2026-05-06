<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; margin: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #D48C66; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #4A2C17; font-size: 22px; }
        .header p { margin: 5px 0; color: #666; }
        .summary { background: #FFF9F5; padding: 10px; margin-bottom: 15px; border-left: 4px solid #D48C66; display: flex; justify-content: space-between; }
        .summary span { font-weight: bold; color: #4A2C17; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #D48C66; color: #fff; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .total { font-weight: bold; color: #2e7d32; }
        .footer { margin-top: 30px; text-align: right; font-size: 9px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SWEET CAKE</h1>
        <p>Laporan Riwayat Penjualan</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <div class="summary">
        <div><span>Total Transaksi:</span> {{ $sales->count() }}</div>
        <div><span>Total Pendapatan:</span> Rp {{ number_format($sales->sum('total_price'), 0, ',', '.') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Pelanggan</th>
                <th width="25%">Kue</th>
                <th width="10%">Qty</th>
                <th width="20%">Harga Satuan</th>
                <th width="20%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $i => $s)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $s->customer_name ?? 'Umum' }}</td>
                <td>{{ $s->product->name }}</td>
                <td align="center">{{ $s->quantity }}</td>
                <td>Rp {{ number_format($s->product->price, 0, ',', '.') }}</td>
                <td class="total">Rp {{ number_format($s->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak otomatis dari Sistem Toko Kue</p>
    </div>
</body>
</html>