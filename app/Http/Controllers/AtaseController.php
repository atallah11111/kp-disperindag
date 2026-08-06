<?php

namespace App\Http\Controllers;

use App\Models\LokasiAtaseItpc;
use App\Models\Negara;

class AtaseController extends Controller
{
    public function index()
    {
        $offices = LokasiAtaseItpc::query()
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get();

        $ataseOffices = $offices->where('jenis', 'atase');
        $countryCodes = Negara::query()->pluck('kode_alpha2', 'nama_negara_id');
        $itpcCountryCodes = [
            'Barcelona' => 'ES',
            'Budapest' => 'HU',
            'Busan' => 'KR',
            'Chennai' => 'IN',
            'Chicago' => 'US',
            'Dubai' => 'AE',
            'Hamburg' => 'DE',
            'Hongkong' => 'HK',
            'Jeddah' => 'SA',
            'Johannesburg' => 'ZA',
            'Lagos' => 'NG',
            'Los Angeles' => 'US',
            'Mexico City' => 'MX',
            'Milan' => 'IT',
            'Osaka' => 'JP',
            'Santiago' => 'CL',
            'Sao Paulo' => 'BR',
            'Shanghai' => 'CN',
            'Sydney' => 'AU',
            'Taipei' => 'TW',
            'Vancouver' => 'CA',
        ];

        $offices->each(function ($office) use ($countryCodes, $itpcCountryCodes) {
            $office->country_code = $office->jenis === 'atase'
                ? $countryCodes[$office->negara] ?? ($office->negara === 'Inggris' ? 'GB' : null)
                : $itpcCountryCodes[$office->kota] ?? null;
        });

        $stats = [
            'atase' => $ataseOffices->count(),
            'itpc' => $offices->where('jenis', 'itpc')->count(),
            'negara' => $ataseOffices->pluck('negara')->filter()->unique()->count(),
        ];

        return view('public.atase', compact('offices', 'stats'));
    }
}
