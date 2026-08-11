<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HsCodeData extends Model
{
    protected $table = 'hs_code_data';

    public $timestamps = false;

    protected $fillable = [
        'chapter_number',
        'page_number',
        'hs_code',
        'hierarchy_level',
        'is_heading',
        'uraian_barang',
        'uraian_barang_raw',
        'description_of_goods',
        'description_of_goods_raw',
        'extraction_method',
    ];
}
