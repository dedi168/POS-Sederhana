<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Tambah Shift Kerja Baru') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-50/50 via-white to-white px-8 py-6 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Formulir Pengaturan Shift</h3>
                    <p class="text-sm text-gray-500 mt-1">Tentukan jam masuk dan jam pulang operasional kerja staf.</p>
                </div>

                <form action="{{ route('hris.shifts.store') }}" method="POST">
                    @csrf

                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Nama
                                Shift</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Contoh: Shift Pagi / Shift Siang"
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                required>
                            @error('name')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jam
                                    Masuk (Start Time)</label>
                                <input type="time" name="start_time" value="{{ old('start_time') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                    required>
                                @error('start_time')
                                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Jam
                                    Pulang (End Time)</label>
                                <input type="time" name="end_time" value="{{ old('end_time') }}"
                                    class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200"
                                    required>
                                @error('end_time')
                                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label
                                class="block text-gray-700 text-xs font-bold uppercase tracking-wider mb-2">Keterangan
                                (Opsional)</label>
                            <textarea name="description" rows="3" placeholder="Catatan tambahan mengenai shift ini..."
                                class="bg-gray-50/50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 block w-full p-3.5 transition duration-200">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div
                        class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end space-x-3.5">
                        <a href="{{ route('hris.shifts.index') }}"
                            class="bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-6 py-2.5 rounded-xl transition duration-200 ease-in-out text-sm shadow-sm">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-7 py-2.5 rounded-xl shadow-md hover:shadow-lg transition duration-200 ease-in-out text-sm">
                            Simpan Shift
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
