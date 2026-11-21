<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Belanja - #{{ $sale->id }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            width: 58mm;
            margin: 0 auto;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }

        .d-flex {
            display: flex;
            justify-content: space-between;
        }

        hr {
            border: dashed 0.5px #000;
        }

        .mb-1 {
            margin-bottom: 5px;
        }

        @media print {
            body {
                width: 100%;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="text-center">
        <h3 class="fw-bold mb-1">TOKO WEB POS</h3>
        <p class="mb-1">Jl. Contoh Alamat No. 123</p>
        <p>Telp: 08123456789</p>
    </div>
    <hr>
    <div class="mb-1">No. Transaksi: #{{ $sale->id }}</div>
    <div class="mb-1">Tanggal: {{ $sale->created_at->format('d/m/Y H:i') }}</div>
    <div class="mb-1">Kasir: {{ $sale->user->name ?? '-' }}</div>
    <hr>

    <div>
        @foreach ($sale->items as $item)
            <div class="fw-bold">{{ $item->product->nama_barang ?? 'Produk' }}</div>
            <div class="d-flex">
                <span>{{ $item->jumlah }} x {{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <hr>
    <div class="d-flex fw-bold">
        <span>TOTAL:</span>
        <span>Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex">
        <span>Metode Pembayaran:</span>
        <span>{{ $sale->metode_pembayaran }}</span>
    </div>
    <div class="d-flex">
        <span>Bayar:</span>
        <span>Rp {{ number_format($sale->bayar, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex">
        <span>Kembali:</span>
        <span>Rp {{ number_format($sale->kembalian, 0, ',', '.') }}</span>
    </div>

    <hr>
    <div class="text-center">
        <p class="mb-1">Terima Kasih Telah Berbelanja!</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <div class="no-print text-center" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 5px 10px; cursor: pointer;">Cetak Ulang</button>
        <a href="{{ route('transactions.index') }}"
            style="display: block; margin-top: 10px; text-decoration: none; color: blue;">Kembali ke Kasir</a>
    </div>
</body>

</html>
