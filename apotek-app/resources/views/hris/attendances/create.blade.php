<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Formulir Absensi (GPS & Foto)') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <form action="{{ route('hris.attendances.store') }}" method="POST" enctype="multipart/form-data">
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

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Tanggal
                                    Absensi</label>
                                <input type="date" name="attendance_date" value="{{ date('Y-m-d') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                            </div>

                            <div>
                                <label
                                    class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Status
                                    Kehadiran</label>
                                <select name="status"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5"
                                    required>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Alpa">Alpa</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jam
                                    Masuk</label>
                                <input type="time" name="clock_in" value="{{ date('H:i') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5">
                            </div>

                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jam
                                    Pulang</label>
                                <input type="time" name="clock_out"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl block w-full p-3.5">
                            </div>
                        </div>

                        <!-- GPS Lokasi Tersembunyi / Otomatis -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <div class="p-4 bg-indigo-50/50 border border-indigo-100 rounded-xl">
                            <p class="text-xs font-semibold text-indigo-700 mb-1" id="location-status">Mendeteksi lokasi
                                GPS Anda...</p>
                            <p class="text-xs text-gray-500">Koordinat akan terekam otomatis saat halaman dimuat.</p>
                        </div>

                        <!-- Upload Foto Selfie -->
                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Foto
                                Selfie Kehadiran</label>
                            <input type="file" name="photo" accept="image/*" capture="user"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-gray-300 rounded-xl bg-gray-50/50"
                                required>
                            <p class="text-xs text-gray-400 mt-1">Gunakan kamera depan perangkat Anda.</p>
                        </div>

                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('hris.attendances.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl text-sm">Batal</a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md text-sm">Simpan
                            Absensi</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Script Geolocation HTML5 -->
    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        document.getElementById('latitude').value = position.coords.latitude;
                        document.getElementById('longitude').value = position.coords.longitude;
                        document.getElementById('location-status').innerText =
                            "Lokasi GPS berhasil didapatkan! (" + position.coords.latitude.toFixed(4) + ", " +
                            position.coords.longitude.toFixed(4) + ")";
                    }, function(error) {
                        document.getElementById('location-status').innerText =
                            "Gagal mendeteksi lokasi: Mohon izinkan akses GPS pada browser.";
                        document.getElementById('location-status').classList.remove('text-indigo-700');
                        document.getElementById('location-status').classList.add('text-rose-600');
                    });
                } else {
                    document.getElementById('location-status').innerText =
                        "Geolocation tidak didukung oleh browser ini.";
                }
            });
        </script>
    @endpush
</x-app-layout>
