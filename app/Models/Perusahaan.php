<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;
    protected $table = 'perusahaan';
    protected $fillable = ['nama_perusahaan', 'alamat_usaha', 'nib', 'tanggal_terbit_oss', 'no_telp'];
    protected $casts = [
        'tanggal_terbit_oss' => 'date'
    ];


    public function kbli()
    {
        return $this->belongsToMany(Kbli::class, 'perusahaan_kbli');
    }

    public function perusahaanKbli()
    {
        return $this->hasMany(Perusahaan::class);
    }
}
