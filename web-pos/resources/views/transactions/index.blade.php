@extends('layouts.app')
@section('title', 'Kasir POS - POS')
@section('page-title', 'Kasir / Transaksi Penjualan')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('transactions.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Kolom Kiri: Scan Barcode & Daftar Produk -->
            <div class="col-md-7">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <!-- Input Scan Barcode -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-upc-scan me-1 text-primary"></i> Scan Barcode / Ketik Kode / Nama Barang
                            </label>
                            <input type="text" id="barcode-input" class="form-control form-control-lg"
                                placeholder="Ketik nama, kode, atau scan barcode..." list="product-suggestions" autofocus
                                autocomplete="off">

                            <!-- Datalist untuk menampilkan saran nama & kode produk secara otomatis -->
                            <datalist id="product-suggestions">
                                @foreach ($products as $product)
                                    <option value="{{ $product->kode_barang }}">
                                    <option value="{{ $product->nama_barang }}">
                                @endforeach
                            </datalist>
                        </div>
                        <hr>
                        <h6 class="fw-bold mb-3"><i class="bi bi-grid me-2 text-primary"></i>Katalog Produk</h6>
                        <div class="row g-2" style="max-height: 380px; overflow-y: auto;">
                            @foreach ($products as $product)
                                <div class="col-md-4">
                                    <div class="card border h-100 product-card p-2 text-center shadow-sm"
                                        style="cursor: pointer;"
                                        onclick="addToCart('{{ $product->id }}', '{{ $product->kode_barang }}', '{{ $product->nama_barang }}', '{{ $product->harga_jual }}', '{{ $product->stok }}')">
                                        <div class="fw-bold text-truncate small">{{ $product->nama_barang }}</div>
                                        <div class="text-muted" style="font-size: 10px;">{{ $product->kode_barang }}</div>
                                        <div class="text-success small fw-semibold">Rp
                                            {{ number_format($product->harga_jual, 0, ',', '.') }}</div>
                                        <div class="text-muted" style="font-size: 11px;">Stok: {{ $product->stok }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Keranjang & Pembayaran -->
            <div class="col-md-5">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-cart3 me-2 text-primary"></i>Keranjang Belanja</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                            <table class="table table-sm align-middle small" id="cart-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th>#</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Item keranjang via JS -->
                                </tbody>
                            </table>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between mb-2 fw-bold fs-5">
                            <span>Total:</span>
                            <span id="grand-total" class="text-primary">Rp 0</span>
                        </div>

                        <!-- Pilihan Metode Pembayaran -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select form-select-sm"
                                onchange="toggleMetodePembayaran()">
                                <option value="Tunai">Tunai (Cash)</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                            </select>
                        </div>

                        <div class="mb-3" id="tunai-section">
                            <label class="form-label small fw-semibold">Jumlah Uang Bayar (Rp)</label>
                            <input type="number" name="bayar" id="bayar" class="form-control" value="0"
                                placeholder="0" oninput="hitungKembalian()">
                        </div>

                        <div class="d-flex justify-content-between mb-3 small fw-bold" id="kembalian-section">
                            <span>Kembalian:</span>
                            <span id="kembalian" class="text-success">Rp 0</span>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" name="action" value="hold" class="btn btn-warning w-50 fw-semibold">
                                <i class="bi bi-pause-circle me-1"></i> Hold Transaksi
                            </button>

                            <button type="submit" name="action" value="checkout" class="btn btn-success w-50 fw-semibold">
                                <i class="bi bi-cash-stack me-1"></i> Selesaikan Pembayaran
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Daftar Transaksi Hold (Antrean Ditahan) -->
                @if (isset($heldSales) && $heldSales->count() > 0)
                    <div class="card border-warning shadow-sm">
                        <div
                            class="card-header bg-warning text-dark py-2 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-pause-circle me-1"></i> Daftar Antrean Hold
                                ({{ $heldSales->count() }})</h6>
                        </div>
                        <div class="card-body p-2">
                            <div class="list-group list-group-flush small">
                                @foreach ($heldSales as $hold)
                                    <div
                                        class="list-group-item d-flex justify-content-between align-items-center px-2 py-2">
                                        <div>
                                            <span class="fw-bold">#ID: {{ $hold->id }}</span><br>
                                            <span class="text-muted" style="font-size: 11px;">
                                                {{ $hold->created_at->format('H:i') }} | Total: Rp
                                                {{ number_format($hold->total_harga, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <div>
                                            <a href="{{ route('transactions.resume', $hold->id) }}"
                                                class="btn btn-sm btn-success py-0 px-2 fw-semibold"
                                                style="font-size: 11px;">
                                                <i class="bi bi-play-fill"></i> Lanjutkan
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </form>

    <!-- Modal Pilihan Setelah Transaksi Berhasil -->
    <div class="modal fade" id="successTransactionModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <div class="modal-body">
                    <div class="mb-3 text-success">
                        <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Transaksi Berhasil Disimpan!</h5>
                    <p class="text-muted small mb-4">Silakan pilih tindakan selanjutnya untuk melanjutkan.</p>

                    <div class="d-grid gap-2">
                        <a href="#" id="btn-cetak" class="btn btn-primary fw-bold py-2">
                            <i class="bi bi-printer me-1"></i> Cetak Struk Belanja
                        </a>
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary py-2">
                            <i class="bi bi-plus-circle me-1"></i> Lanjut Transaksi Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const lastSaleId = urlParams.get('last_sale');

            if (lastSaleId) {
                let btnCetak = document.getElementById('btn-cetak');
                btnCetak.href = "{{ url('/kasir/struk') }}/" + lastSaleId;

                var myModal = new bootstrap.Modal(document.getElementById('successTransactionModal'));
                myModal.show();
            }
        });

        const productsData = @json($products);
        let cart = [];

        document.getElementById('barcode-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                let keyword = this.value.trim().toLowerCase();
                if (!keyword) return;

                // Cari produk berdasarkan kode barang (exact/partial) atau nama barang
                let found = productsData.find(p =>
                    p.kode_barang.toLowerCase() === keyword ||
                    p.nama_barang.toLowerCase() === keyword ||
                    p.nama_barang.toLowerCase().includes(keyword)
                );

                if (found) {
                    addToCart(found.id, found.kode_barang, found.nama_barang, found.harga_jual, found.stok);
                    this.value = ''; // Reset input setelah berhasil ditambahkan
                } else {
                    alert('Produk dengan kode atau nama tersebut tidak ditemukan / stok habis!');
                }
            }
        });

        function addToCart(id, kode, nama, harga, stok) {
            let existing = cart.find(item => String(item.id) === String(id));
            if (existing) {
                if (existing.qty < parseInt(stok)) {
                    existing.qty++;
                } else {
                    alert('Stok produk tidak mencukupi!');
                    return;
                }
            } else {
                cart.push({
                    id: String(id),
                    kode: kode,
                    nama: nama,
                    harga: parseFloat(harga),
                    qty: 1,
                    stok: parseInt(stok)
                });
            }
            renderCart();
        }

        function updateQty(id, qty) {
            let item = cart.find(item => String(item.id) === String(id));
            if (item) {
                let newQty = parseInt(qty);
                if (newQty > item.stok) {
                    alert('Stok tidak mencukupi!');
                    renderCart();
                    return;
                }
                if (newQty > 0) {
                    item.qty = newQty;
                } else {
                    removeFromCart(id);
                }
            }
            renderCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => String(item.id) !== String(id));
            renderCart();
        }

        function renderCart() {
            let tbody = document.querySelector('#cart-table tbody');
            tbody.innerHTML = '';
            let grandTotal = 0;

            cart.forEach(item => {
                let subtotal = item.harga * item.qty;
                grandTotal += subtotal;

                tbody.innerHTML += `
                <tr>
                    <td>${item.nama}
                        <input type="hidden" name="product_id[]" value="${item.id}">
                    </td>
                    <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                    <td style="width: 70px;">
                        <input type="number" name="jumlah[]" class="form-control form-control-sm" value="${item.qty}" min="1" max="${item.stok}" onchange="updateQty('${item.id}', this.value)">
                    </td>
                    <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                    <td><button type="button" class="btn btn-danger btn-sm py-0 px-1" onclick="removeFromCart('${item.id}')"><i class="bi bi-x"></i></button></td>
                </tr>
            `;
            });

            document.getElementById('grand-total').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
            hitungKembalian();
        }

        function toggleMetodePembayaran() {
            let metode = document.getElementById('metode_pembayaran').value;
            let tunaiSection = document.getElementById('tunai-section');
            let kembalianSection = document.getElementById('kembalian-section');
            let bayarInput = document.getElementById('bayar');

            if (metode !== 'Tunai') {
                tunaiSection.style.display = 'none';
                kembalianSection.style.display = 'none';
                bayarInput.value = 0;
            } else {
                tunaiSection.style.display = 'block';
                kembalianSection.style.display = 'flex';
            }
        }

        function hitungKembalian() {
            let grandTotalText = document.getElementById('grand-total').innerText.replace('Rp ', '').replace(/\./g, '');
            let grandTotal = parseFloat(grandTotalText) || 0;
            let bayar = parseFloat(document.getElementById('bayar').value) || 0;
            let kembalian = bayar - grandTotal;

            document.getElementById('kembalian').innerText = kembalian >= 0 ? 'Rp ' + kembalian.toLocaleString('id-ID') :
                'Rp 0';
        }
    </script>

    @if (isset($resumedItems) && count($resumedItems) > 0)
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const resumedItems = @json($resumedItems);
                resumedItems.forEach(item => {
                    if (item.product) {
                        addToCart(item.product.id, item.product.kode_barang, item.product.nama_barang, item
                            .harga_satuan, item.product.stok);
                        let cartItem = cart.find(c => String(c.id) === String(item.product.id));
                        if (cartItem) {
                            cartItem.qty = parseInt(item.jumlah);
                        }
                    }
                });
                renderCart();
            });
        </script>
    @endif

@endsection
