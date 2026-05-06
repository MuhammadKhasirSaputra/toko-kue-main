<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Kue</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #D48C66; padding-bottom: 15px; }
        .header h1 { margin: 0; color: #4A2C17; font-size: 28px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background-color: #4A2C17; color: white; padding: 12px; text-align: left; }
        td { padding: 10px 12px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .low { background-color: #fee2e2; color: #991b1b; }
        .ok { background-color: #dcfce7; color: #166534; }

        .btn-action { 
            display: block; width: 200px; margin: 30px auto; padding: 12px; 
            background: #D48C66; color: white; text-align: center; 
            text-decoration: none; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; font-size: 16px;
        }
        .btn-action:hover { background: #b8734f; }

        /* Sembunyikan tombol saat dicetak */
        @media print {
            .btn-action { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SWEET CAKE</h1>
        <p>Laporan Data Produk Kue - {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Kue</th>
                <th width="15%">Harga</th>
                <th width="10%">Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $product->name }}</strong></td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>
                    @if($product->stock <= 5)
                        <span class="badge low">{{ $product->stock }} (Sedikit)</span>
                    @else
                        <span class="badge ok">{{ $product->stock }}</span>
                    @endif
                </td>
                <td>{{ $product->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <button onclick="window.print()" class="btn-action">🖨️ Simpan sebagai PDF</button>
</body>
</html>