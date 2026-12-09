<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id',
        'stock_added',
        'purchase_price',
        'expired_date',
        'barcode',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}