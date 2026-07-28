<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Negara extends Model
{
    use HasFactory;

    // PASTIKAN SEMUA KOLOM INI DITULIS DI SINI
    protected $fillable = [
        'nama_negara',
        'lat',
        'ing',
        'gambar'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}