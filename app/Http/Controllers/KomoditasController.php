<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\Komoditas; // Kalau nanti pakai database

class KomoditasController extends Controller
{
    // Fungsi untuk memanggil halaman card daftar komoditas
    public function index()
    {
        // Sesuaikan dengan nama file blade-mu (tanpa .blade.php)
        // Misalnya filemu ada di resources/views/komoditas/index.blade.php
        return view('public.komoditas'); 
    }

    // Fungsi untuk memanggil halaman detail (ketika tombol 'Lihat Detail' diklik)
    public function show($id)
    {
        // Nantinya di sini kamu bisa ambil data dari database berdasarkan $id
        // $data = Komoditas::find($id);
        
        // Memanggil view detail dan mengirimkan variabel $id
        return view('komoditas.detail', compact('id'));
    }
}