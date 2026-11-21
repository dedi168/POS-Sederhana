<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }

        .header p {
            margin: 0;
            font-size: 11px;
            color: #555;
        }

        .summary {
            margin-bottom: 15px;
            width: 100%;
        }

        .summary td {
            padding: 5px;
            font-weight: bold;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }

        table.data th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-right {
            text-align: right !important;
        }

        ul {
            margin: 0;
            padding-left: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>LAPORAN PENJUALAN TOKO WEB POS</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d.
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>

    <table class="summary">
        <tr>
            <td>Total Transaksi: {{ $totalTransaksi }} Transaksi</td>
            <td class="text-right">Total Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 15%;">No / Waktu</th>
                <th style="width: 15%;">Kasir</th>
                <th style="width: 12%;">Metode</th>
                <th style="width: 40%;">Rincian Item</th>
                <th style="width: 18%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>
                        <strong>#{{ $sale->id }}</strong><br>
                        <small>{{ $sale->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                    <td>{{ $sale->user->name ?? '-' }}</td>
                    <td>{{ $sale->metode_pembayaran }}</td>
                    <td>
                        <ul>
                            @foreach ($sale->items as $item)
                                <li>{{ $item->product->nama_barang ?? 'Produk' }} ({{ $item->jumlah }} x Rp
                                    {{ number_format($item->harga_satuan, 0, ',', '.') }})</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-right">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
