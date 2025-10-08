<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Komoditas extends Model
{
    use HasFactory;

    protected $table = 'komoditas';

    protected $fillable = [
        'nama_komoditas',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function stok()
    {
        return $this->hasMany(Stok::class, 'komoditas_id');
    }
}
