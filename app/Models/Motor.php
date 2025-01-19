<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'plat_nomor',
        'nip',
        'tipe_motor',
        'merek_motor',
        'keluhan',
        'tahun_motor',
    ];


    // public function motor()
    // {
    //     return $this->belongsTo(Motor::class, 'nip', 'nip');
    // }

    public function motor()
    {
        return $this->belongsTo(Costumer::class, 'nip', 'nip');
    }
}
