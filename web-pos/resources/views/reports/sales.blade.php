@extends('layouts.app')
@section('title', 'Laporan Penjualan - POS')
@section('page-title', 'Laporan Penjualan')

@section('content')
    <!-- Filter Rentang Tanggal -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.sales') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}"
                        required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}"
                        required>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm w-50">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('reports.sales.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                        class="btn btn-danger btn-sm w-50">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title text-white-50 small">Total Pendapatan</h6>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title text-white-50 small">Total Transaksi Berhasil</h6>
                    <h4 class="fw-bold mb-0">{{ $totalTransaksi }} Transaksi</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Laporan -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Rincian Transaksi Penjualan
                ({{ $startDate }} s.d. {{ $endDate }})</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>ID / Waktu</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Item Terjual</th>
                            <th class="text-end">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td>
                                    <span class="fw-bold">#{{ $sale->id }}</span><br>
                                    <span class="text-muted"
                                        style="font-size: 11px;">{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                                </td>
                                <td>{{ $sale->user->name ?? '-' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $sale->metode_pembayaran }}</span>
                                </td>
                                <td>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($sale->items as $item)
                                            <li>{{ $item->product->nama_barang ?? 'Produk' }} ({{ $item->jumlah }} x Rp
                                                {{ number_format($item->harga_satuan, 0, ',', '.') }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="text-end fw-bold text-success">Rp
                                    {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data transaksi pada rentang
                                    tanggal tersebut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Style khusus saat dicetak -->
    <style>
        @media print {
            body {
                background: white;
            }

            .card,
            .card-header {
                border: none !important;
                box-shadow: none !important;
            }

            form,
            .btn,
            .sidebar,
            nav {
                display: none !important;
            }
        }
    </style>
@endsection
