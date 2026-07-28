<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Negara;
use Illuminate\Support\Facades\Storage;

class NegaraController extends Controller
{
    public function index()
    {
        $negaras = Negara::latest()->get();
        return view('admin.negara.index', compact('negaras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_negara' => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_url'  => 'nullable|string'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('uploads/negara', 'public');
        } elseif ($request->filled('gambar_url')) {
            $data['gambar'] = $request->gambar_url;
        }

        Negara::create($data);
        
        return redirect()->back()->with('success', 'Data negara berhasil ditambahkan!');
    }

    // FITUR EDIT
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_negara' => 'required|string|max:255',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'lat'         => 'nullable|string',
            'ing'         => 'nullable|string'
        ]);

        $negara = Negara::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($negara->gambar && !str_starts_with($negara->gambar, 'http')) {
                Storage::disk('public')->delete($negara->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('uploads/negara', 'public');
        }

        $negara->update($data);
        
        return redirect()->back()->with('success', 'Data negara berhasil diperbarui!');
    }

    // FITUR HAPUS
    public function destroy($id)
    {
        $negara = Negara::findOrFail($id);
        
        if ($negara->gambar && !str_starts_with($negara->gambar, 'http')) {
            Storage::disk('public')->delete($negara->gambar);
        }
        
        $negara->products()->delete();
        $negara->delete();
        
        return redirect()->back()->with('success', 'Data negara beserta produk terkait berhasil dihapus!');
    }
}