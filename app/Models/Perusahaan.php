<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Perusahaan extends Model
{
    use HasFactory;
    protected $table = 'perusahaan';
    protected $fillable = ['nama_perusahaan', 'alamat_usaha', 'nib', 'tanggal_terbit_oss', 'no_telp'];
    protected $casts = [
        'tanggal_terbit_oss' => 'date'
    ];

    public function kblis()
    {
        return $this->belongsToMany(
            Kbli::class,
            'perusahaan_kbli',
            'perusahaan_id',
            'kbli_id'
        );
    }

    public function perusahaanKbli()
    {
        return $this->hasMany(Perusahaan::class);
    }
}
