<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiAtaseItpc extends Model
{
    protected $table = 'lokasi_atase_itpc';

    public $timestamps = false;

    protected $appends = [
        'negara',
        'kota',
    ];

    public function getNegaraAttribute(): ?string
    {
        if ($this->jenis === 'atase') {
            $lastDash = strrpos($this->nama, ' - ');
            if ($lastDash !== false) {
                return trim(substr($this->nama, $lastDash + 3));
            }

            return null;
        }

        if ($this->jenis === 'itpc') {
            if (str_contains($this->nama, '(KDEI) Taipei')) {
                return 'Taipei';
            }

            if (str_contains($this->nama, 'Konsul Perdagangan Hongkong')) {
                return 'Hongkong';
            }

            if (str_starts_with($this->nama, 'ITPC ')) {
                return trim(substr($this->nama, 5));
            }

            return null;
        }

        return null;
    }

    public function getKotaAttribute(): ?string
    {
        if ($this->jenis === 'atase') {
            $lastDash = strrpos($this->nama, ' - ');
            if ($lastDash !== false) {
                $prefix = 'Atase Perdagangan ';
                $head = substr($this->nama, 0, $lastDash);

                return str_starts_with($head, $prefix)
                    ? trim(substr($head, strlen($prefix)))
                    : trim($head);
            }

            return null;
        }

        if ($this->jenis === 'itpc') {
            if (str_contains($this->nama, '(KDEI) Taipei')) {
                return 'Taipei';
            }

            if (str_contains($this->nama, 'Konsul Perdagangan Hongkong')) {
                return 'Hongkong';
            }

            if (str_starts_with($this->nama, 'ITPC ')) {
                return trim(substr($this->nama, 5));
            }

            return null;
        }

        return null;
    }
}
