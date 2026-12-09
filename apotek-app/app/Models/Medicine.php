<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'stock',
        'unit',
        'purchase_price',
        'selling_price',
        'expired_date',
        'barcode',
    ];
    public function histories()
    {
        return $this->hasMany(MedicineHistory::class);
    }
}