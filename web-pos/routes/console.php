<?php
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;
use App\Models\BackupSetting;

if (Schema::hasTable('backup_settings')) {
    $setting = BackupSetting::first();

    if ($setting && $setting->frekuensi !== 'manual') {
        $schedule = Schedule::command('db:backup-auto');

        if ($setting->frekuensi === 'daily') {
            $schedule->dailyAt($setting->waktu);
        } elseif ($setting->frekuensi === 'weekly') {
            $schedule->weeklyOn(1, $setting->waktu); // Setiap hari Senin
        } elseif ($setting->frekuensi === 'monthly') {
            $schedule->monthlyOn(1, $setting->waktu); // Setiap tanggal 1
        }
    }
}