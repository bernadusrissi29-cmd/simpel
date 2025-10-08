<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Distributor extends Model
{
    use HasFactory;

    protected $table = 'distributor';

    protected $fillable = [
        'nama_distributor',
        'alamat',
        'kontak',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function getTotalStokAwalAttribute()
    {
        return $this->stoks()->sum('stok_awal');
    }

    public function getTotalPengadaanAttribute()
    {
        return $this->stoks()->sum('pengadaan');
    }

    public function getTotalPenyaluranAttribute()
    {
        return $this->stoks()->sum('penyaluran');
    }

    public function getTotalStokAkhirAttribute()
    {
        return $this->stoks()->sum('stok_akhir');
    }
}
