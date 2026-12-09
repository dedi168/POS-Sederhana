<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Atur Jadwal Shift Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Formulir Penugasan Shift</h3>
                    <p class="text-sm text-gray-500 mt-1">Pilih karyawan, jenis shift, dan tanggal bertugas.</p>
                </div>

                <form action="{{ route('hris.schedules.store') }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Pilih
                                Karyawan</label>
                            <select name="employee_id"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5"
                                required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Pilih
                                Shift Kerja</label>
                            <select name="shift_id"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5"
                                required>
                                <option value="">-- Pilih Shift --</option>
                                @foreach ($shifts as $shf)
                                    <option value="{{ $shf->id }}">{{ $shf->name }}
                                        ({{ date('H:i', strtotime($shf->start_time)) }} -
                                        {{ date('H:i', strtotime($shf->end_time)) }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tanggal
                                Penugasan</label>
                            <input type="date" name="schedule_date"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5"
                                required>
                        </div>
                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('hris.schedules.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl text-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md text-sm">
                            Simpan Jadwal
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
