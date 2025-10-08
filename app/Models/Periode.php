<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = [
        'bulan',
        'tahun',
        'nama_periode',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function stok()
    {
        return $this->hasMany(Stok::class, 'periode_id');
    }

    public static function createFromBulanTahun($bulan, $tahun)
    {
        $namabulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Ags',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des'
        ];

        return self::create([
            'bulan' => $bulan,
            'tahun' => $tahun,
            'nama_periode' => $namabulan[$bulan] . '-' . $tahun
        ]);
    }
}
