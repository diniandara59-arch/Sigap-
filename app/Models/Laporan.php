<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'kategori_id',
    'rt_id',
    'alamat_detail',
    'judul',
    'deskripsi',
    'foto',
    'foto_after',
    'status',
    'rating',
    'ulasan_rating',
    'tanggal_lapor',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function rt()
    {
        return $this->belongsTo(Rt::class);
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class);
    }

    public function riwayatStatuses()
    {
        return $this->hasMany(RiwayatStatus::class);
    }
}
