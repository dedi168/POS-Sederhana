<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Dashboard Apotek') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu Ringkasan Atas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Jenis Obat</p>
                        <h4 class="text-2xl font-black text-gray-900 mt-1">{{ \App\Models\Medicine::count() }}</h4>
                    </div>
                    <div class="bg-indigo-50 text-indigo-600 p-3.5 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-rose-500">Stok Menipis (<= 5)</p>
                                <h4 class="text-2xl font-black text-rose-600 mt-1">
                                    {{ isset($lowStockMedicines) ? $lowStockMedicines->count() : \App\Models\Medicine::where('stock', '<=', 5)->count() }}
                                </h4>
                    </div>
                    <div class="bg-rose-50 text-rose-600 p-3.5 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div
                    class="bg-white overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-500">Hampir Kedaluwarsa</p>
                        <h4 class="text-2xl font-black text-amber-600 mt-1">
                            {{ isset($soonExpiredMedicines) ? $soonExpiredMedicines->count() : \App\Models\Medicine::whereNotNull('expired_date')->where('expired_date', '<=', now()->addDays(60))->count() }}
                        </h4>
                    </div>
                    <div class="bg-amber-50 text-amber-600 p-3.5 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tabel Peringatan: Stok Menipis & Hampir Kedaluwarsa -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Box Stok Menipis -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                    <div class="p-6 border-b border-gray-100 bg-rose-50/30 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900 flex items-center">
                            <span class="w-2.5 h-2.5 bg-rose-500 rounded-full mr-2"></span>
                            Perhatian: Stok Obat Menipis
                        </h3>
                        <span class="text-xs px-2.5 py-1 bg-rose-100 text-rose-700 font-semibold rounded-lg">Stok &le;
                            5</span>
                    </div>
                    <div class="overflow-x-auto p-4">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="text-gray-400 text-xs uppercase font-semibold">
                                    <th class="py-2 text-left">Nama Obat</th>
                                    <th class="py-2 text-left">Kategori</th>
                                    <th class="py-2 text-center">Sisa Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $lowList = isset($lowStockMedicines)
                                        ? $lowStockMedicines
                                        : \App\Models\Medicine::where('stock', '<=', 5)->get();
                                @endphp
                                @forelse($lowList as $item)
                                    <tr>
                                        <td class="py-3 font-bold text-gray-900">{{ $item->name }}</td>
                                        <td class="py-3 text-gray-600">{{ $item->category }}</td>
                                        <td class="py-3 text-center">
                                            <span
                                                class="px-2.5 py-1 bg-rose-50 text-rose-700 font-bold rounded-md border border-rose-100 text-xs">{{ $item->stock }}
                                                {{ $item->unit }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-6 text-center text-gray-400 text-xs">Aman! Tidak
                                            ada stok obat yang menipis.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Box Hampir Kedaluwarsa -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                    <div class="p-6 border-b border-gray-100 bg-amber-50/30 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900 flex items-center">
                            <span class="w-2.5 h-2.5 bg-amber-500 rounded-full mr-2"></span>
                            Perhatian: Mendekati Masa Kedaluwarsa
                        </h3>
                        <span class="text-xs px-2.5 py-1 bg-amber-100 text-amber-700 font-semibold rounded-lg">&le; 60
                            Hari Lagi</span>
                    </div>
                    <div class="overflow-x-auto p-4">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead>
                                <tr class="text-gray-400 text-xs uppercase font-semibold">
                                    <th class="py-2 text-left">Nama Obat</th>
                                    <th class="py-2 text-left">Stok</th>
                                    <th class="py-2 text-left">Tanggal Expired</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @php
                                    $expList = isset($soonExpiredMedicines)
                                        ? $soonExpiredMedicines
                                        : \App\Models\Medicine::whereNotNull('expired_date')
                                            ->where('expired_date', '<=', now()->addDays(60))
                                            ->where('expired_date', '>=', now())
                                            ->get();
                                @endphp
                                @forelse($expList as $item)
                                    <tr>
                                        <td class="py-3 font-bold text-gray-900">{{ $item->name }}</td>
                                        <td class="py-3 text-gray-600">{{ $item->stock }} {{ $item->unit }}</td>
                                        <td class="py-3">
                                            <span
                                                class="px-2.5 py-1 bg-amber-50 text-amber-700 font-bold rounded-md border border-amber-100 text-xs">{{ date('d M Y', strtotime($item->expired_date)) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-6 text-center text-gray-400 text-xs">Aman! Belum
                                            ada obat yang mendekati masa kedaluwarsa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
