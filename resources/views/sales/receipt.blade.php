{{-- resources/views/sales/receipt.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }} - Sweet Cake</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f0eb;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        /* ===== ACTION BAR (tidak ikut print) ===== */
        .action-bar {
            width: 100%;
            background: #fff;
            border-bottom: 1px solid #e8e0d8;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .action-bar .brand {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: #c85a2a;
        }
        .btn-print {
            display: flex; align-items: center; gap-8px;
            gap: 8px;
            background: #c85a2a;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-print:hover { background: #a8451e; }
        .btn-back {
            display: flex; align-items: center; gap: 6px;
            background: transparent;
            color: #666;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px 18px;
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn-back:hover { background: #f5f0eb; }

        /* ===== STRUK CONTAINER ===== */
        .page-wrap {
            padding: 32px 16px 60px;
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .receipt {
            width: 380px;
            background: #fff;
            position: relative;
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
        }

        /* Zigzag top */
        .receipt::before {
            content: '';
            display: block;
            height: 16px;
            background:
                radial-gradient(circle at 10px -4px, #f5f0eb 12px, transparent 13px),
                radial-gradient(circle at 30px -4px, #f5f0eb 12px, transparent 13px);
            background-size: 20px 16px;
            background-repeat: repeat-x;
        }
        /* Zigzag bottom */
        .receipt::after {
            content: '';
            display: block;
            height: 16px;
            background:
                radial-gradient(circle at 10px 20px, #f5f0eb 12px, transparent 13px),
                radial-gradient(circle at 30px 20px, #f5f0eb 12px, transparent 13px);
            background-size: 20px 16px;
            background-repeat: repeat-x;
        }

        .receipt-inner { padding: 0 28px 8px; }

        /* Header toko */
        .store-header {
            text-align: center;
            padding: 20px 0 16px;
            border-bottom: 2px dashed #e8ddd4;
        }
        .store-logo {
            font-family: 'Nunito', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #c85a2a;
            letter-spacing: -0.5px;
            line-height: 1;
        }
        .store-logo span { color: #f0a070; }
        .store-tagline {
            font-size: 11px;
            color: #aaa;
            margin-top: 4px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* Info struk */
        .receipt-meta {
            padding: 14px 0;
            border-bottom: 2px dashed #e8ddd4;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #888;
            margin-bottom: 4px;
        }
        .meta-row strong { color: #333; font-weight: 700; }
        .receipt-no {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            color: #c85a2a;
            font-weight: 700;
        }

        /* Items */
        .items-section { padding: 14px 0; border-bottom: 2px dashed #e8ddd4; }
        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .item-row:last-child { margin-bottom: 0; }
        .item-name {
            font-size: 13px;
            font-weight: 700;
            color: #2a2a2a;
            flex: 1;
        }
        .item-qty {
            font-size: 11px;
            color: #888;
            margin-top: 2px;
        }
        .item-price {
            font-family: 'Space Mono', monospace;
            font-size: 13px;
            color: #2a2a2a;
            font-weight: 700;
            text-align: right;
            flex-shrink: 0;
            margin-left: 12px;
        }

        /* Totals */
        .totals-section { padding: 14px 0; }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #888;
            margin-bottom: 6px;
        }
        .total-row.grand {
            font-size: 15px;
            font-weight: 800;
            color: #2a2a2a;
            margin-top: 8px;
            padding-top: 10px;
            border-top: 2px solid #2a2a2a;
        }
        .total-row.grand .amount {
            font-family: 'Space Mono', monospace;
            color: #c85a2a;
            font-size: 16px;
        }

        /* Barcode area */
        .barcode-section {
            text-align: center;
            padding: 16px 0 20px;
            border-top: 2px dashed #e8ddd4;
        }
        .barcode-lines {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 1.5px;
            height: 40px;
            margin-bottom: 6px;
        }
        .barcode-lines span {
            display: block;
            background: #2a2a2a;
            border-radius: 1px;
        }
        .barcode-num {
            font-family: 'Space Mono', monospace;
            font-size: 10px;
            color: #bbb;
            letter-spacing: 3px;
        }

        /* Thank you */
        .thankyou {
            text-align: center;
            padding: 14px 0 24px;
        }
        .thankyou p {
            font-size: 12px;
            color: #aaa;
            margin: 2px 0;
        }
        .thankyou .big {
            font-size: 14px;
            font-weight: 800;
            color: #c85a2a;
            margin-bottom: 4px;
        }

        /* ===== PRINT STYLES ===== */
        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }
            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .action-bar { display: none !important; }
            .page-wrap { padding: 0; }
            .receipt {
                width: 100%;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    {{-- Action Bar --}}
    <div class="action-bar">
        <div class="brand">🎂 Sweet Cake</div>
        <div style="display:flex;gap:10px;align-items:center;">
            <a href="{{ route('sales.index') }}" class="btn-back">
                ← Kembali
            </a>
            <button class="btn-print" onclick="window.print()">
                🖨️ Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- Receipt --}}
    <div class="page-wrap">
        <div class="receipt">
            <div class="receipt-inner">

                {{-- Header Toko --}}
                <div class="store-header">
                    <div class="store-logo">🎂 Sweet<span>Cake</span></div>
                    <div class="store-tagline">Toko Kue Spesial Anda</div>
                </div>

                {{-- Meta Struk --}}
                <div class="receipt-meta">
                    <div class="meta-row">
                        <span>No. Struk</span>
                        <span class="receipt-no">#{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="meta-row">
                        <span>Tanggal</span>
                        <strong>{{ \Carbon\Carbon::parse($sale->sale_date)->locale('id')->isoFormat('D MMMM Y') }}</strong>
                    </div>
                    <div class="meta-row">
                        <span>Jam</span>
                        <strong>{{ $sale->created_at->format('H:i') }} WIB</strong>
                    </div>
                    @if($sale->customer_name)
                    <div class="meta-row">
                        <span>Pelanggan</span>
                        <strong>{{ $sale->customer_name }}</strong>
                    </div>
                    @endif
                    <div class="meta-row">
                        <span>Kasir</span>
                        <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    </div>
                </div>

                {{-- Items --}}
                <div class="items-section">
                    @if(isset($items) && $items->count() > 0)
                        @foreach($items as $item)
                        <div class="item-row">
                            <div>
                                <div class="item-name">{{ $item->product->name ?? $item->product_name }}</div>
                                <div class="item-qty">{{ $item->quantity }} × Rp {{ number_format($item->price ?? ($item->total_price / $item->quantity), 0, ',', '.') }}</div>
                            </div>
                            <div class="item-price">Rp {{ number_format($item->total_price, 0, ',', '.') }}</div>
                        </div>
                        @endforeach
                    @else
                        {{-- Single item (dari sales biasa) --}}
                        <div class="item-row">
                            <div>
                                <div class="item-name">{{ $sale->product->name }}</div>
                                <div class="item-qty">{{ $sale->quantity }} × Rp {{ number_format($sale->total_price / $sale->quantity, 0, ',', '.') }}</div>
                            </div>
                            <div class="item-price">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</div>
                        </div>
                    @endif
                </div>

                {{-- Totals --}}
                <div class="totals-section">
                    @php
                        $subtotal = isset($items) && $items->count() > 0
                            ? $items->sum('total_price')
                            : $sale->total_price;
                    @endphp
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row">
                        <span>Diskon</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="total-row grand">
                        <span>TOTAL</span>
                        <span class="amount">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Barcode dekoratif --}}
                <div class="barcode-section">
                    <div class="barcode-lines">
                        @php
                            $widths = [2,1,3,1,2,2,1,3,2,1,2,3,1,2,1,3,2,1,2,2,1,3,2,1,3,1,2,2,1,2,3,1];
                            $heights = [40,35,40,30,38,40,32,40,38,35,40,38,30,40,35,40,38,32,40,38,35,40,30,38,40,35,40,32,38,40,35,40];
                        @endphp
                        @foreach($widths as $i => $w)
                            <span style="width:{{ $w }}px; height:{{ $heights[$i] }}px;"></span>
                        @endforeach
                    </div>
                    <div class="barcode-num">{{ str_pad($sale->id, 12, '0', STR_PAD_LEFT) }}</div>
                </div>

                {{-- Thank you --}}
                <div class="thankyou">
                    <p class="big">Terima Kasih! 🎂</p>
                    <p>Semoga harimu semakin manis</p>
                    <p>Kunjungi kami lagi ya! ✨</p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
