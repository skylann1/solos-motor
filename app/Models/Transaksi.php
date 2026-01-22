<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'costumer_id',
        'kerusakan',
        'sparepart',
        'biaya_perbaikan',
        'biaya_sparepart',
        'status_perbaikan',
        'harga_final',
    ];

    // Relasi ke Costumer
    public function costumer()
    {
        return $this->belongsTo(Costumer::class);
    }
}
