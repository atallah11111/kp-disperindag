<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // 🟢 Wajib tambahkan ini
use Illuminate\Http\Request;
use App\Models\Product; // 🟢 Wajib import model Product
use App\Models\Negara;  // 🟢 Wajib import model Negara untuk dropdown

class ProductController extends Controller
{
    /**
     * Menampilkan halaman daftar produk
     */
    public function index()
    {
        // Mengambil data produk beserta relasi negaranya
        $products = Product::with('negara')->latest()->get();
        
        // Mengambil data negara untuk form pilihan
        $negaras = Negara::all(); 
        
        return view('admin.product.index', compact('products', 'negaras'));
    }

    /**
     * Menyimpan data produk baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'negara_id'    => 'required|exists:negaras,id',
            'nama_product' => 'required|string|max:255',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Maks 2MB
        ]);

        $data = $request->all();

        // Proses upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('uploads/product', 'public');
        }

        Product::create($data); // Menyimpan ke tabel products
        
        return redirect()->back()->with('success', 'Product beserta gambar berhasil ditambahkan!');
    }
}