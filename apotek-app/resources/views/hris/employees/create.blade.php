<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Tambah Karyawan Baru') }}
            </h2>
            <span
                class="text-xs font-semibold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                Modul HRIS - Apotek
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2.5 text-indigo-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                        Formulir Registrasi Staf & Tenaga Kesehatan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1 ml-7">Lengkapi data profil, jabatan, serta informasi lisensi
                        profesional dengan benar.</p>
                </div>

                <form action="{{ route('hris.employees.store') }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">NIP
                                (Nomor Induk Pegawai)</label>
                            <input type="text" name="nip" value="{{ old('nip') }}"
                                placeholder="Contoh: 199001012024011001"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                required>
                            @error('nip')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Nama
                                Lengkap & Gelar</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}"
                                placeholder="Contoh: dr. Aulia Rahma, Apt."
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                required>
                            @error('full_name')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Role /
                                Jabatan di Apotek</label>
                            <select name="role"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Owner" {{ old('role') == 'Owner' ? 'selected' : '' }}>Owner</option>
                                <option value="Apoteker" {{ old('role') == 'Apoteker' ? 'selected' : '' }}>Apoteker
                                    Penanggung Jawab (APA)</option>
                                <option value="TTK" {{ old('role') == 'TTK' ? 'selected' : '' }}>TTK (Tenaga Teknis
                                    Kefarmasian)</option>
                                <option value="Kasir" {{ old('role') == 'Kasir' ? 'selected' : '' }}>Kasir /
                                    Administrasi</option>
                            </select>
                            @error('role')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Nomor
                                    Lisensi (STRA / SIPA / STRTTK)</label>
                                <input type="text" name="license_number" value="{{ old('license_number') }}"
                                    placeholder="Nomor surat izin resmi"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200">
                            </div>

                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Masa
                                    Berlaku Lisensi</label>
                                <input type="date" name="license_expiry" value="{{ old('license_expiry') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200">
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Gaji
                                Pokok Bulanan (Rp)</label>
                            <div class="relative">
                                <span
                                    class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-500 font-semibold text-sm">Rp</span>
                                <input type="number" step="0.01" name="base_salary"
                                    value="{{ old('base_salary') }}" placeholder="3500000"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full pl-12 p-3.5 transition duration-200"
                                    required>
                            </div>
                            @error('base_salary')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('hris.employees.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl transition duration-200 ease-in-out text-sm shadow-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md hover:shadow-lg transition duration-200 ease-in-out text-sm flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Karyawan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
