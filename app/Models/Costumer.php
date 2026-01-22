<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Costumer extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama',
        'user_id',
        'google_id',
        'google_token',
        'plat_nomor',
        'status_acc',
        'no_hp',
        'alamat',
        'telepon',
        'email',
        'tanggal_masuk',
    ];

    // Relasi ke motor berdasarkan NIP
    public function motor()
    {
        return $this->hasOne(Motor::class, 'nip', 'nip');
    }

    // Relasi ke transaksi (1 costumer bisa punya banyak transaksi)
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Relasi ke user (jika ada login user yang punya costumer)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaksiTerakhir()
    {
        return $this->hasOne(Transaksi::class)->latestOfMany();
    }
}
