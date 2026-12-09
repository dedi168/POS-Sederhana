<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Formulir Pembuatan Slip Gaji') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Hitung Gaji Bulanan Staf</h3>
                    <p class="text-sm text-gray-500 mt-1">Masukkan komponen gaji pokok, tunjangan, dan potongan.</p>
                </div>

                <form action="{{ route('hris.payrolls.store') }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Pilih
                                Karyawan</label>
                            <select name="employee_id"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Bulan</label>
                                <select name="month"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni" selected>Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember">Desember</option>
                                </select>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tahun</label>
                                <input type="number" name="year" value="{{ date('Y') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Gaji
                                    Pokok (Rp)</label>
                                <input type="number" name="basic_salary" placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tunjangan
                                    (Rp)</label>
                                <input type="number" name="allowance" placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5">
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Potongan
                                    (Rp)</label>
                                <input type="number" name="deduction" placeholder="0"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Status
                                Pembayaran</label>
                            <select name="status"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                required>
                                <option value="Pending">Pending</option>
                                <option value="Paid">Lunas (Paid)</option>
                            </select>
                        </div>
                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('hris.payrolls.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl text-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md text-sm">
                            Simpan Slip Gaji
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
