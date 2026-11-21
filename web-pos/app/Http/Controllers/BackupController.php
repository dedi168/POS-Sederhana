<?php

namespace App\Http\Controllers;

use App\Models\BackupSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function index()
    {
        $setting = BackupSetting::firstOrCreate([], [
            'frekuensi' => 'daily',
            'waktu' => '23:00',
            'simpan_maksimal' => 7,
        ]);

        // Ambil daftar file backup yang tersimpan
        $files = collect(Storage::disk('local')->files('backups'))
            ->map(function ($file) {
                return [
                    'name' => basename($file),
                    'size' => round(Storage::disk('local')->size($file) / 1024, 2) . ' KB',
                    'date' => date('d/m/Y H:i:s', Storage::disk('local')->lastModified($file)),
                ];
            })
            ->sortByDesc('name')
            ->values();

        return view('backups.index', compact('setting', 'files'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'frekuensi' => 'required|in:manual,daily,weekly,monthly',
            'waktu' => 'required',
            'simpan_maksimal' => 'required|integer|min:1|max:50',
        ]);

        $setting = BackupSetting::first();
        $setting->update($request->only(['frekuensi', 'waktu', 'simpan_maksimal']));

        return back()->with('success', 'Pengaturan jadwal backup otomatis berhasil disimpan!');
    }

    public function runNow()
    {
        Artisan::call('db:backup-auto');
        return back()->with('success', 'Backup database manual berhasil dijalankan!');
    }

    public function download($filename)
    {
        $path = 'backups/' . $filename;
        if (!Storage::disk('local')->exists($path)) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        return Storage::disk('local')->download($path);
    }

    public function destroy($filename)
    {
        $path = 'backups/' . $filename;
        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        return back()->with('success', 'File backup berhasil dihapus.');
    }
}