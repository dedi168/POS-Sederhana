<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Restock Obat: ') }} {{ $medicine->name }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Formulir Penambahan Stok Barang Masuk</h3>
                    <p class="text-sm text-gray-500 mt-1">Stok saat ini: <span
                            class="font-bold text-indigo-600">{{ $medicine->stock }} {{ $medicine->unit }}</span></p>
                </div>

                <form action="{{ route('inventory.medicines.restock.store', $medicine->id) }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jumlah
                                Stok Masuk (Tambahan)</label>
                            <input type="number" name="stock_added" placeholder="Contoh: 50"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Harga
                                    Beli Baru (Rp)</label>
                                <input type="number" name="purchase_price" value="{{ $medicine->purchase_price }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tanggal
                                    Kedaluwarsa (Batch Baru)</label>
                                <input type="date" name="expired_date"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>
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
                            Simpan & Tambah Stok
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
