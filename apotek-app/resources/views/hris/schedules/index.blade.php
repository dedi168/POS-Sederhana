<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Jadwal Shift Karyawan') }}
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
                        <h3 class="text-lg font-bold text-gray-900">Daftar Penugasan Shift Harian</h3>
                        <p class="text-sm text-gray-500">Kelola jadwal masuk staf berdasarkan tanggal.</p>
                    </div>
                    <a href="{{ route('hris.schedules.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-md transition duration-200 text-sm">
                        + Buat Jadwal Baru
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama
                                    Karyawan</th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Shift
                                </th>
                                <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Jam
                                    Kerja</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($schedules as $schedule)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        {{ date('d M Y', strtotime($schedule->schedule_date)) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $schedule->employee->full_name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600 font-semibold">
                                        {{ $schedule->shift->name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $schedule->shift ? date('H:i', strtotime($schedule->shift->start_time)) . ' - ' . date('H:i', strtotime($schedule->shift->end_time)) : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <form action="{{ route('hris.schedules.destroy', $schedule->id) }}"
                                            method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-rose-600 hover:text-rose-900 font-semibold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada
                                        jadwal shift yang dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
