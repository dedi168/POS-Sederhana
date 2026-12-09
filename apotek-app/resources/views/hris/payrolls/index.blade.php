<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Manajemen Penggajian (Payroll)') }}
            </h2>
            <span
                class="text-xs font-semibold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                HRIS - Apotek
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
                        <h3 class="text-lg font-bold text-gray-900">Rekapitulasi Gaji Staf</h3>
                        <p class="text-sm text-gray-500">Kelola slip gaji dan status pembayaran bulanan.</p>
                    </div>
                    <a href="{{ route('hris.payrolls.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition duration-200 text-sm">
                        + Buat Slip Gaji
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Periode
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama
                                    Karyawan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Gaji
                                    Pokok</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">
                                    Tunjangan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Potongan
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Gaji
                                    Bersih</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Status
                                </th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($payrolls as $item)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ $item->month }} {{ $item->year }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->employee->full_name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">Rp
                                        {{ number_format($item->basic_salary, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-emerald-600">+ Rp
                                        {{ number_format($item->allowance, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-rose-600">- Rp
                                        {{ number_format($item->deduction, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-indigo-600">Rp
                                        {{ number_format($item->net_salary, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if ($item->status == 'Paid')
                                            <span
                                                class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-100 font-semibold text-xs">Lunas
                                                (Paid)</span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg border border-amber-100 font-semibold text-xs">Pending</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <form action="{{ route('hris.payrolls.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus data gaji ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada
                                        data penggajian tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
