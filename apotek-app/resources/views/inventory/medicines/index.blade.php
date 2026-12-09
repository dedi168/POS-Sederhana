<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Manajemen Stok & Inventaris Obat') }}
            </h2>
            <span
                class="text-xs font-semibold px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                Apotek - Stok
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-r shadow-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                <div class="p-6 sm:p-8 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Daftar Stok Obat & Alkes</h3>
                        <p class="text-sm text-gray-500">Pantau ketersediaan barang dan harga jual apotek.</p>
                    </div>
                    <a href="{{ route('inventory.medicines.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition duration-200 text-sm">
                        + Tambah Obat Baru
                    </a>

                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Barcode
                                    Obat</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama
                                    Obat</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Kategori
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Stok
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Harga
                                    Beli</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Harga
                                    Jual</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Expired
                                    Date</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($medicines as $med)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ $med->barcode }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ $med->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <span
                                            class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold">{{ $med->category }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($med->stock <= 5)
                                            <span
                                                class="px-2.5 py-1 bg-rose-50 text-rose-700 rounded-lg border border-rose-100 font-bold text-xs">{{ $med->stock }}
                                                {{ $med->unit }} (Menipis)</span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100 font-semibold text-xs">{{ $med->stock }}
                                                {{ $med->unit }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp
                                        {{ number_format($med->purchase_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">Rp
                                        {{ number_format($med->selling_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $med->expired_date ? date('d M Y', strtotime($med->expired_date)) : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex items-center justify-center space-x-3">
                                            <a href="{{ route('inventory.medicines.restock', $med->id) }}"
                                                class="text-emerald-600 hover:text-emerald-900 font-semibold">+
                                                Restock</a>
                                            <a href="{{ route('inventory.medicines.edit', $med->id) }}"
                                                class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                            <form action="{{ route('inventory.medicines.destroy', $med->id) }}"
                                                method="POST" onsubmit="return confirm('Hapus data obat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada
                                        data obat tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="flex justify-between items-center mb-4">
                        <!-- Dropdown Pilih Jumlah Item per Halaman -->
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <span>Tampilkan</span>
                            <select onchange="window.location.href = this.value"
                                class="bg-white border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-indigo-500">
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 10, 'page' => 1]) }}"
                                    {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 25, 'page' => 1]) }}"
                                    {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 50, 'page' => 1]) }}"
                                    {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="{{ request()->fullUrlWithQuery(['per_page' => 100, 'page' => 1]) }}"
                                    {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                            <span>data per halaman</span>
                        </div>
                    </div>

                    <!-- Tabel Data Anda -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <!-- Header & Isi Tabel -->
                        </table>
                    </div>

                    <!-- Link Pagination Bawaan Laravel -->
                    <div class="mt-4">
                        {{ $medicines->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
