@extends('layouts.app')

@section('title', 'Tambah Produk - POS')
@section('page-title', 'Tambah Produk Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Form Tambah Produk</h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Kode Barang</label>
                                <input type="text" name="kode_barang" class="form-control"
                                    value="{{ old('kode_barang') }}" placeholder="Contoh: BRG001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control"
                                    value="{{ old('nama_barang') }}" placeholder="Contoh: Susu UHT" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Harga Beli (Modal)</label>
                                <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}"
                                    placeholder="15000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Harga Jual</label>
                                <input type="number" name="harga_jual" class="form-control" value="{{ old('harga_jual') }}"
                                    placeholder="18500" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Stok Awal</label>
                                <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Stok Minimal (Batas Peringatan)</label>
                                <input type="number" name="stok_minimal" class="form-control"
                                    value="{{ old('stok_minimal', 5) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Kadaluarsa (Opsional)</label>
                                <input type="date" name="tanggal_kadaluarsa" class="form-control"
                                    value="{{ old('tanggal_kadaluarsa') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Supplier</label>
                                <select name="supplier_id" class="form-select">
                                    <option value="">-- Pilih Supplier --</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Produk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
