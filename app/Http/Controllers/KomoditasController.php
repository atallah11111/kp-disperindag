<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KomoditasController extends Controller
{
    public function index()
    {
        return view('public.komoditas'); 
    }

    // Pastikan fungsi show($id) bentuknya seperti ini:
    public function show($id)
    {
        // Data DUMMY sementara untuk uji coba halaman detail
        $data = [
            'id' => $id,
            'title' => 'Kopi Arabika Ijen',
            'category' => 'Pertanian',
            'image' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'description' => 'Kopi Arabika Ijen merupakan salah satu komoditas unggulan Jawa Timur yang ditanam di dataran tinggi pegunungan Ijen.',
            'hs_code' => '0901.21.20',
            'volume' => '1.200 Ton / Tahun',
            'destinations' => [
                ['country' => 'Jepang', 'code' => 'jp'],
                ['country' => 'Amerika', 'code' => 'us'],
                ['country' => 'Jerman', 'code' => 'de'],
            ],
            'requirements' => [
                'Pemberitahuan Ekspor Barang (PEB)',
                'Memiliki Nomor Induk Berusaha (NIB)',
                'Sertifikat Fitosanitari dari Badan Karantina',
            ]
        ];

        // Wajib mengirimkan compact('data') agar variabel $data terbaca di file detail.blade.php
        return view('public.detail', compact('data'));
    }
}