<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Costumer extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nip',
        'alamat',
        'telepon',
        'email',
        'status_perbaikan',
        'harga_final',
    ];

    public function motor()
    {
        return $this->hasOne(Motor::class, 'nip', 'nip');
    }
}

