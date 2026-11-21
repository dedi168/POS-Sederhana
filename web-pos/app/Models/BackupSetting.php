<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupSetting extends Model
{
    protected $fillable = [
        'frekuensi',
        'waktu',
        'simpan_maksimal',
        'terakhir_backup',
    ];
}
