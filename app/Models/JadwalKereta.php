<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalKereta extends Model
{
    use HasFactory;

    protected $table = 'jadwal_kereta';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'gambar',
        'nama_kereta',
        'stasiun_awal',
        'stasiun_tujuan',
        'waktu_keberangkatan',
        'waktu_kedatangan',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_jadwal';
    }
}
