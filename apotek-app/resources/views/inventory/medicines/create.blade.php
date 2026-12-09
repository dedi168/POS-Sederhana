<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Tambah Data Obat Baru') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-emerald-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Formulir Inventaris Obat</h3>
                    <p class="text-sm text-gray-500 mt-1">Masukkan informasi detail obat, stok awal, harga, dan masa
                        kedaluwarsa.</p>
                </div>

                <form action="{{ route('inventory.medicines.store') }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Barcode
                                    Obat</label>
                                <input type="text" name="barcode" value="{{ old('barcode') }}"
                                    placeholder="Contoh: 12345678"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Nama
                                    Obat</label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="Contoh: Paracetamol 500mg"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Kategori</label>
                                <input type="text" name="category" value="{{ old('category') }}"
                                    placeholder="Contoh: Tablet / Sirup / Antibiotik"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jumlah
                                    Stok</label>
                                <input type="number" name="stock" value="{{ old('stock') }}" placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Satuan</label>
                                <input type="text" name="unit" value="{{ old('unit') }}"
                                    placeholder="Contoh: Strip / Botol / Box / Pcs"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Harga
                                    Beli (Rp)</label>
                                <input type="number" name="purchase_price" value="{{ old('purchase_price') }}"
                                    placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Harga
                                    Jual (Rp)</label>
                                <input type="number" name="selling_price" value="{{ old('selling_price') }}"
                                    placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tanggal
                                Kedaluwarsa (Expired Date)</label>
                            <input type="date" name="expired_date" value="{{ old('expired_date') }}"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5">
                        </div>
                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('inventory.medicines.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl text-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md text-sm">
                            Simpan Obat
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
