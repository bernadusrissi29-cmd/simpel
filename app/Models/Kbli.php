<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kbli extends Model
{
    use HasFactory;
    protected $table = 'kbli';
    protected $fillable = ['id_perusahaan', 'kode_kbli', 'judul_kbli'];

    public function perusahaans()
    {
        return $this->belongsToMany(
            PelakuUsaha::class,
            'data_usaha',
            'kbli_id',
            'pelaku_usaha_id'
        );
    }

    public function perusahaanKbli()
    {
        return $this->hasMany(PerusahaanKbli::class);
    }
}
