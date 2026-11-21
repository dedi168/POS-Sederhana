@extends('layouts.app')
@section('title', 'Backup Database - POS')
@section('page-title', 'Backup Database Otomatis')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Pengaturan Jadwal Backup -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-gear me-2 text-primary"></i>Pengaturan Jadwal Otomatis</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('backups.settings') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Frekuensi Backup</label>
                            <select name="frekuensi" id="frekuensi" class="form-select form-select-sm"
                                onchange="toggleWaktu()">
                                <option value="manual" {{ $setting->frekuensi == 'manual' ? 'selected' : '' }}>Nonaktif
                                    (Hanya Manual)</option>
                                <option value="daily" {{ $setting->frekuensi == 'daily' ? 'selected' : '' }}>Setiap Hari
                                    (Harian)</option>
                                <option value="weekly" {{ $setting->frekuensi == 'weekly' ? 'selected' : '' }}>Setiap Minggu
                                    (Hari Senin)</option>
                                <option value="monthly" {{ $setting->frekuensi == 'monthly' ? 'selected' : '' }}>Setiap
                                    Bulan (Tanggal 1)</option>
                            </select>
                        </div>

                        <div class="mb-3" id="waktu-group">
                            <label class="form-label small fw-semibold">Jam Eksekusi Backup</label>
                            <input type="time" name="waktu" class="form-control form-control-sm"
                                value="{{ $setting->waktu }}" required>
                            <div class="form-text" style="font-size: 11px;">Disarankan memilih jam di luar operasional toko
                                (misal: 23:00).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Maksimal File Disimpan</label>
                            <input type="number" name="simpan_maksimal" class="form-control form-control-sm"
                                value="{{ $setting->simpan_maksimal }}" min="1" max="50" required>
                            <div class="form-text" style="font-size: 11px;">File terlama akan otomatis dihapus jika melebihi
                                batas ini.</div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </form>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                        <span>Backup Terakhir:</span>
                        <span class="fw-bold text-dark">
                            {{ $setting->terakhir_backup ? \Carbon\Carbon::parse($setting->terakhir_backup)->format('d/m/Y H:i') : 'Belum pernah' }}
                        </span>
                    </div>

                    <form action="{{ route('backups.run') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-cloud-arrow-up me-1"></i> Backup Sekarang (Manual)
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar File Backup -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-hdd-stack me-2 text-primary"></i>Riwayat File Backup (.SQL)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Waktu Dibuat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($files as $file)
                                    <tr>
                                        <td class="fw-semibold text-primary">{{ $file['name'] }}</td>
                                        <td>{{ $file['size'] }}</td>
                                        <td>{{ $file['date'] }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('backups.download', $file['name']) }}"
                                                class="btn btn-outline-primary btn-sm py-0 px-2" title="Download SQL">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <form action="{{ route('backups.destroy', $file['name']) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Hapus file backup ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"
                                                    title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada file backup
                                            tersimpan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleWaktu() {
            const freq = document.getElementById('frekuensi').value;
            document.getElementById('waktu-group').style.display = (freq === 'manual') ? 'none' : 'block';
        }
        document.addEventListener("DOMContentLoaded", toggleWaktu);
    </script>
@endsection
