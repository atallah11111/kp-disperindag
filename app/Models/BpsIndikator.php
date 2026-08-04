<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BpsIndikator extends Model
{
    protected $table = 'bps_indikator';

    public $timestamps = false;

    protected $fillable = [
        'indikator',
        'kategori',
        'tahun',
        'bulan',
        'nilai',
    ];
}
