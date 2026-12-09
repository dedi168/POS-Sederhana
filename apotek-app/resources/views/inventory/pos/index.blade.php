<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900 leading-tight">
                {{ __('Kasir / Transaksi Penjualan') }}
            </h2>

            <div class="flex items-center space-x-3">
                <!-- TOMBOL BUKA LAYAR PELANGGAN DITARO DI SINI -->
                <button
                    @click="window.open('{{ route('inventory.pos.display') }}', 'CustomerDisplay', 'width=1024,height=768')"
                    class="inline-flex items-center px-3 py-1.5 bg-indigo-50 border border-indigo-300 rounded-lg text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition shadow-xs">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Buka Layar Pelanggan
                </button>

                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 bg-white border border-rose-300 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="posApp()">

            <!-- Kolom Kiri: Input & Katalog Produk -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Box Scan / Input Kode / Nama -->
                <div class="bg-white p-5 shadow-sm sm:rounded-xl border border-gray-200">
                    <label class="block text-xs font-bold uppercase tracking-wider text-indigo-600 mb-2">
                        Scan Barcode / Ketik Kode / Nama Barang
                    </label>
                    <input type="text" x-model="search" @input="currentPage = 1" @keyup.enter="handleBarcodeScan()"
                        placeholder="Ketik nama, kode, atau scan barcode..."
                        class="w-full bg-gray-50/50 border border-indigo-200 text-sm rounded-lg p-3.5 focus:ring-2 focus:ring-indigo-500 focus:bg-white transition"
                        autofocus>
                </div>

                <!-- Box Katalog Produk + Pagination -->
                <div
                    class="bg-white p-5 shadow-sm sm:rounded-xl border border-gray-200 flex flex-col justify-between min-h-[55vh]">
                    <div>
                        <!-- Header Katalog & Dropdown Jumlah Per Halaman -->
                        <div
                            class="flex flex-wrap justify-between items-center gap-2 mb-4 pb-3 border-b border-gray-100">
                            <div>
                                <h3 class="font-bold text-gray-800 text-sm">Katalog Produk</h3>
                                <span class="text-[11px] text-gray-400"
                                    x-text="'Total: ' + filteredMedicines.length + ' produk'"></span>
                            </div>

                            <div class="flex items-center space-x-2 text-xs text-gray-600">
                                <span>Tampilkan:</span>
                                <select x-model.number="perPage" @change="currentPage = 1"
                                    class="bg-gray-50 border border-gray-300 rounded-lg px-2.5 py-1 text-xs font-semibold focus:ring-2 focus:ring-indigo-500">
                                    <option value="6">6</option>
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                </select>
                                <span>item</span>
                            </div>
                        </div>

                        <!-- Grid Kartu Produk Sesuai Halaman Aktif -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <template x-for="med in paginatedMedicines" :key="med.id">
                                <div @click="addToCart(med)"
                                    class="p-4 bg-white hover:bg-indigo-50/30 border border-gray-200 hover:border-indigo-400 rounded-xl cursor-pointer transition shadow-xs flex flex-col justify-between text-center group">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm group-hover:text-indigo-600 transition"
                                            x-text="med.name"></h4>
                                        <span class="text-[11px] text-gray-400 font-mono"
                                            x-text="med.barcode ? med.barcode : '-' "></span>
                                    </div>
                                    <div class="mt-3">
                                        <div class="font-bold text-emerald-600 text-sm"
                                            x-text="'Rp ' + Number(med.selling_price).toLocaleString()"></div>
                                        <div class="text-[11px] text-gray-500 mt-0.5" x-text="'Stok: ' + med.stock">
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <div x-show="filteredMedicines.length === 0"
                                class="col-span-2 text-center text-gray-400 py-12 text-sm">
                                Produk tidak ditemukan.
                            </div>
                        </div>
                    </div>

                    <!-- Kontrol Navigasi Halaman (Prev / Next) -->
                    <div x-show="totalPages > 1"
                        class="mt-6 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-500">
                            Halaman <span class="font-bold text-gray-800" x-text="currentPage"></span> dari <span
                                class="font-bold text-gray-800" x-text="totalPages"></span>
                        </span>
                        <div class="inline-flex space-x-1.5">
                            <button @click="prevPage()" :disabled="currentPage === 1"
                                :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100'"
                                class="px-3 py-1.5 border border-gray-300 rounded-lg font-semibold text-gray-700 transition">
                                &laquo; Sebelumnya
                            </button>
                            <button @click="nextPage()" :disabled="currentPage === totalPages"
                                :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100'"
                                class="px-3 py-1.5 border border-gray-300 rounded-lg font-semibold text-gray-700 transition">
                                Selanjutnya &raquo;
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Keranjang Belanja & Pembayaran -->
            <div class="bg-white p-5 shadow-sm sm:rounded-xl border border-gray-200 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center border-b pb-3 mb-4">
                        <h3 class="font-bold text-gray-800 text-sm">Keranjang Belanja</h3>
                        <!-- Tombol Daftar Pesanan Ditahan (Hold List) -->
                        <div class="relative" x-data="{ openHold: false }">
                            <button @click="openHold = !openHold"
                                class="text-xs bg-amber-100 text-amber-800 font-semibold px-2.5 py-1 rounded-lg hover:bg-amber-200 transition">
                                Held (<span x-text="heldCarts.length"></span>)
                            </button>
                            <!-- Tombol Buka Customer Display -->

                            <div x-show="openHold" @click.away="openHold = false"
                                class="absolute right-0 mt-2 w-64 bg-white border border-gray-200 rounded-xl shadow-lg p-3 z-50 space-y-2">
                                <p class="text-xs font-bold text-gray-500 uppercase">Pesanan Ditahan</p>
                                <template x-for="(held, hIndex) in heldCarts" :key="hIndex">
                                    <div class="flex justify-between items-center bg-gray-50 p-2 rounded-lg text-xs">
                                        <div>
                                            <span class="font-bold text-gray-800" x-text="held.name"></span>
                                            <p class="text-[10px] text-gray-400" x-text="held.items.length + ' item'">
                                            </p>
                                        </div>
                                        <button @click="restoreCart(hIndex); openHold = false"
                                            class="bg-indigo-600 text-white px-2 py-1 rounded font-semibold text-[10px]">Ambil</button>
                                    </div>
                                </template>
                                <div x-show="heldCarts.length === 0" class="text-center text-gray-400 text-xs py-2">
                                    Tidak ada hold pesanan</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Keranjang -->
                    <div class="overflow-x-auto max-h-[30vh]">
                        <table class="min-w-full divide-y divide-gray-100 text-xs">
                            <thead>
                                <tr class="text-gray-400 font-semibold">
                                    <th class="py-2 text-left">Item</th>
                                    <th class="py-2 text-right">Harga</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                    <th class="py-2 text-center">#</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <template x-for="(item, index) in cart" :key="index">
                                    <tr>
                                        <td class="py-2.5 font-medium text-gray-900" x-text="item.name"></td>
                                        <td class="py-2.5 text-right text-gray-600"
                                            x-text="Number(item.selling_price).toLocaleString()"></td>
                                        <td class="py-2.5 text-center">
                                            <div
                                                class="inline-flex items-center space-x-1 bg-gray-100 px-1.5 py-0.5 rounded">
                                                <button @click="updateQty(index, -1)"
                                                    class="font-bold text-gray-600 hover:text-black px-1">-</button>
                                                <span class="font-bold text-gray-900" x-text="item.quantity"></span>
                                                <button @click="updateQty(index, 1)"
                                                    class="font-bold text-gray-600 hover:text-black px-1">+</button>
                                            </div>
                                        </td>
                                        <td class="py-2.5 text-right font-semibold text-gray-900"
                                            x-text="Number(item.selling_price * item.quantity).toLocaleString()"></td>
                                        <td class="py-2.5 text-center">
                                            <button @click="removeItem(index)"
                                                class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <div x-show="cart.length === 0" class="text-center text-gray-400 py-10 text-xs">
                            Keranjang masih kosong
                        </div>
                    </div>
                </div>

                <!-- Bagian Total & Pembayaran -->
                <div class="border-t pt-4 space-y-3">
                    <div class="flex justify-between items-center text-lg font-black text-gray-900">
                        <span>Total:</span>
                        <span class="text-indigo-600" x-text="'Rp ' + Number(totalAmount).toLocaleString()"></span>
                    </div>

                    <!-- Pilihan Metode Pembayaran -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Metode
                            Pembayaran</label>
                        <select x-model="paymentMethod" @change="handlePaymentMethodChange()"
                            class="w-full bg-gray-50/50 border border-gray-300 text-xs rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500">
                            <option value="Tunai">Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                            <option value="Debit">Debit / Credit Card</option>
                        </select>
                    </div>

                    <!-- Tampilan Dinamis Berdasarkan Metode Pembayaran -->
                    <div x-show="paymentMethod === 'QRIS'"
                        class="p-3 bg-indigo-50/50 border border-indigo-100 rounded-xl text-center space-y-2">
                        <p class="text-[11px] font-bold text-indigo-900">Scan QRIS untuk Pembayaran</p>
                        <div class="inline-block bg-white p-2 rounded-lg border shadow-xs">
                            <img src="{{ asset('images/qris-dummy.png') }}" alt="QRIS Apotek"
                                class="w-32 h-32 object-contain mx-auto">
                        </div>
                        <p class="text-[10px] text-gray-500">Silakan scan menggunakan m-Banking atau E-Wallet</p>
                    </div>

                    <div x-show="paymentMethod === 'Transfer'"
                        class="p-3 bg-amber-50/50 border border-amber-100 rounded-xl space-y-1.5 text-xs">
                        <p class="font-bold text-amber-900 flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                </path>
                            </svg>
                            Informasi Rekening Tujuan
                        </p>
                        <div class="bg-white p-2 rounded-lg border border-amber-200 text-gray-700 space-y-1">
                            <div class="flex justify-between">
                                <span class="font-semibold">BCA:</span>
                                <span class="font-mono font-bold text-gray-900">1234-5678-9012</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-semibold">Mandiri:</span>
                                <span class="font-mono font-bold text-gray-900">9876-5432-1098</span>
                            </div>
                            <p class="text-[10px] text-gray-400 pt-1 border-t">A/N : PT Apotek Sehat Indonesia</p>
                        </div>
                    </div>

                    <!-- Input Jumlah Bayar (Dinonaktifkan jika non-tunai agar otomatis pas) -->
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Jumlah
                            Uang Bayar (Rp)</label>
                        <input type="number" x-model.number="paidAmount" :disabled="paymentMethod !== 'Tunai'"
                            :class="paymentMethod !== 'Tunai' ? 'bg-gray-100 text-gray-500 cursor-not-allowed' :
                                'bg-gray-50/50'"
                            placeholder="0"
                            class="w-full border border-gray-300 text-xs rounded-lg p-2.5 focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Jumlah
                            Uang Bayar (Rp)</label>
                        <input type="number" x-model.number="paidAmount" placeholder="0"
                            class="w-full bg-gray-50/50 border border-gray-300 text-xs rounded-lg p-2.5">
                    </div>

                    <div class="flex justify-between items-center text-xs font-semibold text-gray-700">
                        <span>Kembalian:</span>
                        <span class="text-emerald-600 font-bold"
                            x-text="'Rp ' + Number(changeAmount).toLocaleString()"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <button @click="holdCart"
                            class="bg-amber-400 hover:bg-amber-500 text-gray-900 font-bold py-2.5 rounded-lg text-xs transition shadow-xs">
                            Hold Transaksi
                        </button>
                        <button @click="checkout"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-lg text-xs transition shadow-xs">
                            Selesaikan Pembayaran
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Hidden Print Area untuk Cetak Struk Nota -->
    <div id="print-area" class="hidden">
        <div style="width: 300px; font-family: monospace; font-size: 12px; padding: 10px; color: #000;">
            <div style="text-align: center; margin-bottom: 10px;">
                <h3 style="font-size: 16px; font-weight: bold; margin: 0;">APOTEK APP</h3>
                <p style="margin: 2px 0;">Jl. Sehat No. 123, Kota Apotek</p>
                <p style="margin: 2px 0;">Telp: 0812-3456-7890</p>
            </div>
            <div style="border-bottom: 1px dashed #000; margin-bottom: 8px;"></div>
            <p style="margin: 2px 0;">No. Nota : <span x-text="lastReceipt.invoice"></span></p>
            <p style="margin: 2px 0;">Tanggal : <span x-text="lastReceipt.date"></span></p>
            <p style="margin: 2px 0;">Kasir : <span x-text="lastReceipt.cashier"></span></p>
            <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>
            <template x-for="item in lastReceipt.items">
                <div style="margin-bottom: 6px;">
                    <div style="font-weight: bold;" x-text="item.name"></div>
                    <div style="display: flex; justify-content: space-between;">
                        <span x-text="item.quantity + ' x ' + Number(item.selling_price).toLocaleString()"></span>
                        <span x-text="Number(item.selling_price * item.quantity).toLocaleString()"></span>
                    </div>
                </div>
            </template>
            <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>
            <div style="display: flex; justify-content: space-between; font-weight: bold;">
                <span>Total Belanja:</span>
                <span x-text="'Rp ' + Number(lastReceipt.total).toLocaleString()"></span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>Bayar (<span x-text="lastReceipt.method"></span>):</span>
                <span x-text="'Rp ' + Number(lastReceipt.paid).toLocaleString()"></span>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>Kembalian:</span>
                <span x-text="'Rp ' + Number(lastReceipt.change).toLocaleString()"></span>
            </div>
            <div style="border-bottom: 1px dashed #000; margin: 8px 0;"></div>
            <div style="text-align: center; margin-top: 10px;">
                <p style="margin: 2px 0;">Terima Kasih Atas Kunjungan Anda</p>
                <p style="margin: 2px 0;">Semoga Lekas Sembuh</p>
            </div>
        </div>
    </div>

    <!-- Skrip Alpine.js POS -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('posApp', () => ({
                medicines: @json($medicines),
                search: '',
                currentPage: 1,
                perPage: 6,
                cart: [],
                paidAmount: 0,
                paymentMethod: 'Tunai (Cash)',
                heldCarts: JSON.parse(localStorage.getItem('held_carts') || '[]'),
                updateLocalStorage() {
                    localStorage.setItem('pos_cart', JSON.stringify(this.cart));
                    localStorage.setItem('pos_payment_method', this.paymentMethod);
                    localStorage.setItem('pos_total', this.totalAmount);
                },
                lastReceipt: {
                    invoice: '',
                    date: '',
                    cashier: 'Admin',
                    items: [],
                    total: 0,
                    paid: 0,
                    change: 0,
                    method: ''
                },

                get filteredMedicines() {
                    if (this.search.trim() === '') return this.medicines;
                    let keyword = this.search.toLowerCase();
                    return this.medicines.filter(m =>
                        m.name.toLowerCase().includes(keyword) ||
                        (m.category && m.category.toLowerCase().includes(keyword)) ||
                        (m.barcode && m.barcode.toLowerCase().includes(keyword))
                    );
                },
                get totalPages() {
                    return Math.ceil(this.filteredMedicines.length / this.perPage) || 1;
                },
                get paginatedMedicines() {
                    let start = (this.currentPage - 1) * this.perPage;
                    let end = start + this.perPage;
                    return this.filteredMedicines.slice(start, end);
                },
                nextPage() {
                    if (this.currentPage < this.totalPages) this.currentPage++;
                },
                prevPage() {
                    if (this.currentPage > 1) this.currentPage--;
                },
                paymentMethod: 'Tunai',

                handlePaymentMethodChange() {
                    if (this.paymentMethod !== 'Tunai') {
                        // Jika memilih QRIS, Transfer, atau Debit, otomatis bayar pas sesuai total
                        this.paidAmount = this.totalAmount;
                    } else {
                        // Jika kembali ke tunai, kosongkan input bayar
                        this.paidAmount = 0;
                    }
                    this.updateLocalStorage();
                },
                handleBarcodeScan() {
                    let keyword = this.search.trim();
                    let found = this.medicines.find(m => m.barcode && m.barcode.toLowerCase() ===
                        keyword.toLowerCase());
                    if (found) {
                        this.addToCart(found);
                        this.search = '';
                        this.currentPage = 1;
                    }
                },
                addToCart(med) {
                    localStorage.setItem('pos_cart', JSON.stringify(this.cart));
                    let existing = this.cart.find(item => item.id === med.id);
                    if (existing) {
                        if (existing.quantity < med.stock) {
                            existing.quantity++;
                        } else {
                            alert('Stok tidak mencukupi!');
                        }
                    } else {
                        this.cart.push({
                            id: med.id,
                            name: med.name,
                            selling_price: med.selling_price,
                            quantity: 1,
                            stock: med.stock
                        });
                    }
                    this.updateLocalStorage();
                },
                updateQty(index, change) {
                    let item = this.cart[index];
                    let newQty = item.quantity + change;
                    if (newQty > 0 && newQty <= item.stock) {
                        item.quantity = newQty;
                    } else if (newQty <= 0) {
                        this.cart.splice(index, 1);
                    } else {
                        alert('Stok maksimum tercapai!');
                    }
                },
                removeItem(index) {
                    this.cart.splice(index, 1);
                },
                holdCart() {
                    if (this.cart.length === 0) {
                        alert('Keranjang masih kosong untuk ditahan!');
                        return;
                    }
                    let customerName = prompt('Masukkan nama pelanggan / catatan untuk pesanan ini:',
                        'Pelanggan ' + (this.heldCarts.length + 1));
                    if (!customerName) return;

                    this.heldCarts.push({
                        name: customerName,
                        items: [...this.cart]
                    });
                    localStorage.setItem('held_carts', JSON.stringify(this.heldCarts));
                    this.cart = [];
                    this.paidAmount = 0;
                    alert('Pesanan berhasil ditahan (Hold).');
                    this.updateLocalStorage();
                },
                restoreCart(index) {
                    if (this.cart.length > 0) {
                        if (!confirm('Keranjang saat ini ada isinya. Timpa dengan pesanan hold?'))
                            return;
                    }
                    this.cart = this.heldCarts[index].items;
                    this.heldCarts.splice(index, 1);
                    localStorage.setItem('held_carts', JSON.stringify(this.heldCarts));
                },
                get totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.selling_price * item
                        .quantity), 0);
                },
                get changeAmount() {
                    return this.paidAmount > this.totalAmount ? this.paidAmount - this.totalAmount :
                        0;
                },
                checkout() {
                    if (this.cart.length === 0) {
                        alert('Keranjang masih kosong!');
                        return;
                    }
                    if (this.paidAmount < this.totalAmount) {
                        alert('Uang pembayaran kurang dari total belanja!');
                        return;
                    }

                    fetch('{{ route('inventory.pos.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                cart: this.cart,
                                paid_amount: this.paidAmount
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.lastReceipt = {
                                    invoice: data.invoice,
                                    date: new Date().toLocaleString(),
                                    cashier: 'Admin Apotek',
                                    items: [...this.cart],
                                    total: this.totalAmount,
                                    paid: this.paidAmount,
                                    change: this.changeAmount,
                                    method: this.paymentMethod
                                };

                                alert('Transaksi Berhasil! No. Nota: ' + data.invoice);

                                setTimeout(() => {
                                    this.printReceipt();
                                }, 500);

                                setTimeout(() => {
                                    window.location.reload();
                                }, 1500);
                            } else {
                                alert('Gagal: ' + data.message);
                            }
                        })
                        .catch(err => alert('Terjadi kesalahan pada sistem.'));
                },
                printReceipt() {
                    let printContents = document.getElementById('print-area').innerHTML;
                    let originalContents = document.body.innerHTML;
                    document.body.innerHTML = printContents;
                    window.print();
                    document.body.innerHTML = originalContents;
                    window.location.reload();
                }
            }))
        });
    </script>
</x-app-layout>
