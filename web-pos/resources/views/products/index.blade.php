@extends('layouts.app')

@section('title', 'Data Produk - POS')
@section('page-title', 'Manajemen Produk')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Produk & Supplier</h6>
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>
        <div class="card-body p-0">
            @if (session('success'))
                <div class="alert alert-success m-3 alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Nama Barang</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th>Supplier</th>
                            <th>Kadaluarsa</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($products as $item)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td class="text-muted">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td class="fw-semibold text-success">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ $item->stok <= $item->stok_minimal ? 'bg-warning text-dark' : 'bg-primary' }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                                <td>{{ $item->tanggal_kadaluarsa ? \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->format('d M Y') : '-' }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $products->links() }}
        </div>
    </div>

@endsection
