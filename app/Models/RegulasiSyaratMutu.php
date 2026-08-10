<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegulasiSyaratMutu extends Model
{
    protected $table = 'regulasi_syarat_mutu';

    public $timestamps = false;

    protected $fillable = [
        'produk_id',
        'negara_id',
        'slug',
        'link_detail',
        'source_url',
        'ringkasan',
        'executive_summary',
        'isi_regulasi_text',
        'isi_regulasi_html',
        'jumlah_negara_tujuan',
        'tanggal_terbit',
        'scraped_at',
    ];

    public function produk()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function negara()
    {
        return $this->belongsTo(Negara::class, 'negara_id');
    }
}
