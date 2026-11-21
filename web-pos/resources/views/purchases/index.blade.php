@extends('layouts.app')
@section('title', 'Daftar Pembelian - POS')
@section('page-title', 'Riwayat Pembelian Barang (Restock)')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-cart-plus me-2 text-primary"></i>Data Pembelian dari Supplier</h6>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Pembelian
            </a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Admin/Kasir</th>
                            <th>Total Biaya</th>
                            <th>Detail Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $purchase)
                            <tr>
                                <td>{{ $purchase->tanggal_pembelian }}</td>
                                <td class="fw-semibold">{{ $purchase->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $purchase->user->name ?? '-' }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($purchase->total_biaya, 0, ',', '.') }}
                                </td>
                                <td>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($purchase->items as $item)
                                            <li>{{ $item->product->nama_barang ?? 'Produk Dihapus' }} ({{ $item->jumlah }} x
                                                Rp {{ number_format($item->harga_beli, 0, ',', '.') }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data transaksi pembelian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $purchases->links() }}
            </div>
        </div>
    </div>
@endsection
