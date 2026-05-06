<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kue</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #D48C66; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #4A2C17; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #D48C66; color: #fff; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .badge { padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold; }
        .low { background: #fee; color: #c33; }
        .ok { background: #efe; color: #3c3; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SWEET CAKE</h1>
        <p>Laporan Data Produk Kue</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama Kue</th>
                <th width="20%">Harga</th>
                <th width="15%">Stok</th>
                <th width="30%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $p->name }}</strong></td>
                <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                <td>
                    @if($p->stock <= 5)
                        <span class="badge low">{{ $p->stock }} (Rendah)</span>
                    @else
                        <span class="badge ok">{{ $p->stock }}</span>
                    @endif
                </td>
                <td>{{ $p->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak otomatis dari Sistem Toko Kue</p>
    </div>
</body>
</html>