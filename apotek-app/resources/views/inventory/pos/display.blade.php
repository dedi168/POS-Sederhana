<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Display - Apotek App</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-slate-950 text-white h-screen flex flex-col justify-between p-8 select-none" x-data="customerDisplay()">

    <!-- Header / Branding -->
    <div class="text-center">
        <h1 class="text-2xl font-black tracking-wider text-indigo-400">APOTEK SEHAT</h1>
        <p class="text-xs text-slate-400">Silakan periksa belanjaan dan lakukan pembayaran</p>
    </div>

    <!-- Konten Utama: Bagian Pembayaran (Kiri) & Ringkasan Belanja (Kanan) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center max-w-5xl mx-auto w-full">

        <!-- BAGIAN KIRI: Tampil Dinamis Sesuai Metode Pembayaran -->
        <div
            class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-2xl flex flex-col items-center justify-center text-center min-h-[320px]">

            <!-- 1. Jika Metode: QRIS -->
            <template x-if="paymentMethod === 'QRIS'">
                <div class="space-y-3">
                    <p class="text-sm font-bold text-indigo-400 uppercase tracking-wider">Scan QRIS Pembayaran</p>
                    <div class="bg-white p-4 rounded-2xl shadow-inner inline-block">
                        <img src="{{ asset('images/qris-dummy.png') }}" alt="QRIS"
                            class="w-52 h-52 object-contain mx-auto">
                    </div>
                    <p class="text-xs text-slate-400">Gunakan m-Banking atau E-Wallet Anda</p>
                </div>
            </template>

            <!-- 2. Jika Metode: Transfer Bank -->
            <template x-if="paymentMethod === 'Transfer'">
                <div class="space-y-3 w-full text-left">
                    <p class="text-sm font-bold text-amber-400 uppercase tracking-wider text-center">Informasi Rekening
                        Tujuan</p>
                    <div class="bg-slate-800 p-4 rounded-2xl border border-slate-700 space-y-3 text-xs">
                        <div class="flex justify-between border-b border-slate-700 pb-2">
                            <span class="text-slate-400 font-semibold">BCA:</span>
                            <span class="font-mono font-bold text-slate-100 text-sm">1234-5678-9012</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400 font-semibold">Mandiri:</span>
                            <span class="font-mono font-bold text-slate-100 text-sm">9876-5432-1098</span>
                        </div>
                        <p class="text-[10px] text-slate-400 text-center pt-1">A/N : PT Apotek Sehat Indonesia</p>
                    </div>
                </div>
            </template>

            <!-- 3. Jika Metode: Tunai (Cash) atau Debit -->
            <template x-if="paymentMethod === 'Tunai' || paymentMethod === 'Debit'">
                <div class="space-y-3">
                    <div
                        class="w-16 h-16 bg-indigo-500/10 text-indigo-400 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-300">Metode Pembayaran: <span class="text-indigo-400"
                            x-text="paymentMethod"></span></p>
                    <p class="text-xs text-slate-400">Silakan lakukan pembayaran langsung ke kasir.</p>
                </div>
            </template>

        </div>

        <!-- BAGIAN KANAN: Ringkasan Belanja & Total -->
        <div
            class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl flex flex-col justify-between h-[320px]">
            <div>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">Daftar Belanja</h3>
                <div class="space-y-2 overflow-y-auto max-h-40 pr-1">
                    <template x-for="item in cart" :key="item.id">
                        <div class="flex justify-between text-xs border-b border-slate-800/60 pb-1.5">
                            <span class="text-slate-300" x-text="item.name + ' (' + item.quantity + 'x)'"></span>
                            <span class="font-semibold text-slate-100"
                                x-text="'Rp ' + Number(item.selling_price * item.quantity).toLocaleString()"></span>
                        </div>
                    </template>
                    <div x-show="cart.length === 0" class="text-slate-500 text-xs italic py-10 text-center">
                        Menunggu kasir memasukkan item...
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-bold text-slate-400">Total Tagihan:</span>
                    <span class="text-2xl font-black text-emerald-400"
                        x-text="'Rp ' + Number(totalAmount).toLocaleString()"></span>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="text-center text-slate-500 text-xs">
        Terima kasih telah berbelanja di Apotek Sehat • Semoga Lekas Sembuh
    </div>

    <script>
        function customerDisplay() {
            return {
                cart: [],
                paymentMethod: 'Tunai',
                get totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.selling_price * item.quantity), 0);
                },
                init() {
                    // Ambil data awal dari localStorage
                    if (localStorage.getItem('pos_cart')) {
                        this.cart = JSON.parse(localStorage.getItem('pos_cart'));
                    }
                    if (localStorage.getItem('pos_payment_method')) {
                        this.paymentMethod = localStorage.getItem('pos_payment_method');
                    }

                    // Sinkronisasi real-time antar tab/jendela via storage event
                    window.addEventListener('storage', (event) => {
                        if (event.key === 'pos_cart') {
                            this.cart = JSON.parse(event.newValue || '[]');
                        }
                        if (event.key === 'pos_payment_method') {
                            this.paymentMethod = event.newValue || 'Tunai';
                        }
                    });
                }
            }
        }
    </script>
</body>

</html>
