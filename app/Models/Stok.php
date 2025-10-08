<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stok extends Model
{
    use HasFactory;

    protected $table = 'stok';
    protected $fillable = [
        'distributor_id',
        'komoditas_id',
        'periode_id',
        'nama_produk',
        'satuan',
        'harga',
        'stok_awal',
        'pengadaan',
        'jumlah',
        'penyaluran',
        'stok_akhir',
    ];

    protected $casts = [
        'stok_awal' => 'float',
        'pengadaan' => 'float',
        'jumlah' => 'float',
        'penyaluran' => 'float',
        'stok_akhir' => 'float',
    ];

    // Auto calculate before saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($stok) {
            $stok->jumlah = $stok->stok_awal + $stok->pengadaan;
            $stok->stok_akhir = $stok->jumlah - $stok->penyaluran;
        });
    }
    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class, 'komoditas_id');
    }

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'distributor_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    // Scopes for easy filtering
    public function scopeByPeriode($query, $periodeId)
    {
        return $query->where('periode_id', $periodeId);
    }

    public function scopeByDistributor($query, $distributorId)
    {
        return $query->where('distributor_id', $distributorId);
    }

    public function scopeByKomoditas($query, $komoditasId)
    {
        return $query->where('komoditas_id', $komoditasId);
    }
}
