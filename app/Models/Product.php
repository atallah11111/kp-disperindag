<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'negara_id',
        'nama_produk',
        'gambar',
    ];

    public function negara()
    {
        return $this->belongsTo(Negara::class, 'negara_id');
    }

    public function regulasiSyaratMutu()
    {
        return $this->hasMany(RegulasiSyaratMutu::class, 'produk_id');
    }
}
