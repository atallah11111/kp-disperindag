<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Negara extends Model
{
    use HasFactory;

    // PASTIKAN SEMUA KOLOM INI DITULIS DI SINI
    protected $table = 'negara';

    protected $fillable = [
        'nama_negara',
        'kode_alpha2',
        'kode_alpha3',
        'lat',
        'lng',
        'nama_negara_id',
        'gambar',
    ];

    protected $appends = [
        'flag_class',
    ];

    public function getFlagClassAttribute(): string
    {
        return 'fi fi-'.strtolower($this->kode_alpha2);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function regulasiSyaratMutu()
    {
        return $this->hasMany(RegulasiSyaratMutu::class, 'negara_id');
    }
}
