@extends('layouts.app')
@section('title', 'Update Supplier - POS')
@section('page-title', 'Update Supplier')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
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
                    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Supplier</label>
                            <input type="text" name="nama_supplier" class="form-control"
                                value="{{ old('nama_supplier') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">No. Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}"
                                placeholder="08123456789">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Batal</a>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
