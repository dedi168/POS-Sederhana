@extends('layouts.app')
@section('title', 'Tambah Pembelian - POS')
@section('page-title', 'Form Pembelian / Restock Barang')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('purchases.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Supplier</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $s)
                                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Pembelian</label>
                        <input type="date" name="tanggal_pembelian" class="form-control" value="{{ date('Y-m-d') }}"
                            required>
                    </div>
                </div>

                <hr>
                <h6 class="fw-bold mb-3">Daftar Barang yang Dibeli</h6>

                <div id="product-list">
                    <div class="row product-row mb-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small">Produk</label>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">
                                    <i class="bi bi-upc-scan me-1 text-primary"></i> Scan Barcode / Ketik Kode / Nama Barang
                                </label>
                                <input type="text" id="barcode-input" class="form-control form-control-lg"
                                    placeholder="Ketik nama, kode, atau scan barcode..." list="product-suggestions"
                                    autofocus autocomplete="off">

                                <!-- Datalist untuk memunculkan pilihan nama & kode produk secara otomatis saat diketik -->
                                <datalist id="product-suggestions">
                                    @foreach ($products as $product)
                                        <option value="{{ $product->kode_barang }}"> - {{ $product->nama_barang }}</option>
                                        <option value="{{ $product->nama_barang }}">
                                    @endforeach
                                </datalist>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Jumlah Beli</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" placeholder="Qty"
                                required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Harga Beli Satuan</label>
                            <input type="number" name="harga_beli[]" class="form-control" min="0" placeholder="Rp"
                                required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-sm remove-row w-100" style="display: none;"><i
                                    class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-row" class="btn btn-secondary btn-sm mt-2"><i
                        class="bi bi-plus-lg me-1"></i> Tambah Baris Produk</button>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('purchases.index') }}" class="btn btn-light btn-sm">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Transaksi Pembelian</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script sederhana untuk tambah baris produk dinamis -->
    <script>
        document.getElementById('add-row').addEventListener('click', function() {
            let productList = document.getElementById('product-list');
            let newRow = productList.querySelector('.product-row').cloneNode(true);
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            newRow.querySelector('.remove-row').style.display = 'block';
            productList.appendChild(newRow);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-row') || e.target.closest('.remove-row')) {
                e.target.closest('.product-row').remove();
            }
        });
        // Fungsi Pencarian & Scan (Barcode, Kode Barang, atau Nama Produk)
        document.getElementById('barcode-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                let keyword = this.value.trim().toLowerCase();
                if (!keyword) return;

                // Cari produk berdasarkan kesamaan kode barang atau nama barang
                let found = productsData.find(p =>
                    p.kode_barang.toLowerCase() === keyword ||
                    p.nama_barang.toLowerCase() === keyword ||
                    p.nama_barang.toLowerCase().includes(keyword)
                );

                if (found) {
                    addToCart(found.id, found.kode_barang, found.nama_barang, found.harga_jual, found.stok);
                    this.value = ''; // Reset input setelah berhasil masuk keranjang
                } else {
                    alert('Produk dengan kode atau nama tersebut tidak ditemukan / stok habis!');
                }
            }
        });
    </script>
@endsection
