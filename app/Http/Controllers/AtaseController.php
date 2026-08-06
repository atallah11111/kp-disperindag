<?php

namespace App\Http\Controllers;

use App\Models\LokasiAtaseItpc;

class AtaseController extends Controller
{
    public function index()
    {
        $offices = LokasiAtaseItpc::query()
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get();

        $ataseOffices = $offices->where('jenis', 'atase');

        $stats = [
            'atase' => $ataseOffices->count(),
            'itpc' => $offices->where('jenis', 'itpc')->count(),
            'negara' => $ataseOffices->pluck('negara')->filter()->unique()->count(),
        ];

        return view('public.atase', compact('offices', 'stats'));
    }
}
