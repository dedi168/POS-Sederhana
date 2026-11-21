<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\BackupSetting;
use Carbon\Carbon;

class DatabaseBackupCommand extends Command
{
    protected $signature = 'db:backup-auto';
    protected $description = 'Backup database MySQL ke file SQL secara otomatis';

    public function handle()
    {
        $folder = 'backups';
        if (!Storage::disk('local')->exists($folder)) {
            Storage::disk('local')->makeDirectory($folder);
        }

        $filename = 'backup-' . Carbon::now()->format('Y-m-d_H-i-s') . '.sql';
        $path = Storage::disk('local')->path($folder . '/' . $filename);

        // Proses Export SQL via PDO
        $tables = DB::select('SHOW TABLES');
        $dbName = env('DB_DATABASE');
        $keyName = 'Tables_in_' . $dbName;

        $sqlScript = "-- Backup Database Web POS\n";
        $sqlScript .= "-- Tanggal: " . Carbon::now()->format('d/m/Y H:i:s') . "\n\n";
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$keyName;

            // Struktur Tabel
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`");
            $sqlScript .= "DROP TABLE IF EXISTS `$tableName`;\n";
            $sqlScript .= $createTable[0]->{'Create Table'} . ";\n\n";

            // Data Tabel
            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $rowArray = (array) $row;
                $columns = array_map(fn($col) => "`$col`", array_keys($rowArray));
                $values = array_map(function ($val) {
                    if (is_null($val)) return 'NULL';
                    return "'" . addslashes($val) . "'";
                }, array_values($rowArray));

                $sqlScript .= "INSERT INTO `$tableName` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
            $sqlScript .= "\n";
        }

        $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($path, $sqlScript);

        // Update status waktu terakhir backup & bersihkan file lama
        $setting = BackupSetting::first();
        if ($setting) {
            $setting->update(['terakhir_backup' => Carbon::now()]);

            $files = collect(Storage::disk('local')->files($folder))
                ->sortByDesc(fn($file) => Storage::disk('local')->lastModified($file))
                ->values();

            if ($files->count() > $setting->simpan_maksimal) {
                foreach ($files->slice($setting->simpan_maksimal) as $oldFile) {
                    Storage::disk('local')->delete($oldFile);
                }
            }
        }

        $this->info("Backup berhasil dibuat: {$filename}");
    }
}