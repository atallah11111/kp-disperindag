<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HsCodeSource extends Model
{
    protected $table = 'hs_code_sources';

    protected $fillable = [
        'section',
        'chapter_number',
        'chapter_title',
        'pdf_url',
        'local_path',
        'status',
    ];
}
