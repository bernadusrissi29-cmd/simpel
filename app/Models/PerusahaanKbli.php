<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanKbli extends Model
{
    protected $table = "data_usaha";
    protected $fillable = [
        'pelaku_usaha_id',
        'kbli_id'
    ];

    public function pelaku_usaha()
    {
        return $this->belongsTo(PelakuUsaha::class);
    }

    public function kbli()
    {
        return $this->belongsTo(Kbli::class);
    }
}
