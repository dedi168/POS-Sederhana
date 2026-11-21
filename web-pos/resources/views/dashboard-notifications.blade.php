@extends('layouts.app')
@section('title', 'Semua Notifikasi - POS')
@section('page-title', $title)

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-bell me-2 text-primary"></i>{{ $title }}</h6>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali
                ke Dashboard</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga Jual</th>
                            <th class="{{ $type === 'stock' ? 'text-end' : 'text-center' }}">
                                {{ $type === 'stock' ? 'Sisa Stok' : 'Tanggal Kadaluarsa' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->kode_barang }}</td>
                                <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                @if ($type === 'stock')
                                    <td class="text-end fw-bold text-danger">{{ $item->stok }}</td>
                                @else
                                    <td class="text-center fw-bold text-danger">{{ $item->tanggal_kadaluarsa }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada data peringatan saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
