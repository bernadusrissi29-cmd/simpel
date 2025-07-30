<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanKbli extends Model
{
    protected $table = "perusahaan_kbli";
    protected $fillable = [
        'id_perusahaan',
        'id_kbli'
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function kbli()
    {
        return $this->belongsTo(Kbli::class);
    }
}
