<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PelakuUsaha extends Model
{
    use HasFactory;
    protected $table = 'pelaku_usaha';
    protected $fillable = ['nama_pelaku_usaha', 'alamat_usaha', 'nib', 'tanggal_terbit_oss', 'no_telp'];
    protected $casts = [
        'tanggal_terbit_oss' => 'date'
    ];

    public function kblis()
    {
        return $this->belongsToMany(
            Kbli::class,
            'data_usaha',
            'pelaku_usaha_id',
            'kbli_id'
        );
    }

    public function perusahaanKbli()
    {
        return $this->hasMany(PelakuUsaha::class);
    }
}
