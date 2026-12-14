<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    use HasFactory;

    protected $fillable = ['nama_rt', 'nama_rw'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }
}
