<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RegulasiSyaratMutu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KomoditasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $sort   = $request->query('sort', 'az');

        $produkQuery = Product::query()->with([
            'regulasiSyaratMutu' => function ($query) {
                $query->select('id', 'produk_id', 'negara_id');
            },
            'regulasiSyaratMutu.negara' => function ($query) {
                $query->select('id', 'nama_negara_id', 'kode_alpha2');
            },
        ]);

        if ($search) {
            $produkQuery->where('nama_produk', 'like', '%' . $search . '%');
        }

        $produkQuery->orderBy('nama_produk', $sort === 'za' ? 'desc' : 'asc');

        $produks = $produkQuery->get()->map(function (Product $product) {
            $negaraUnique = $product->regulasiSyaratMutu
                ->pluck('negara')
                ->unique('id')
                ->sortBy('nama_negara_id')
                ->values();

            $product->top3Negara = $negaraUnique->take(3)->map(function ($negara) {
                return [
                    'nama_negara_id' => $negara->nama_negara_id,
                    'kode_alpha2'    => $negara->kode_alpha2,
                    'flag_class'     => $negara->flag_class,
                ];
            });

            $product->totalNegaraTujuan = $negaraUnique->count();

            return $product;
        });

        $komoditasTerlaris = Product::withCount('regulasiSyaratMutu')
            ->orderByDesc('regulasi_syarat_mutu_count')
            ->first();

        $stats = [
            'totalKomoditas'    => $produks->count(),
            'totalNegaraTujuan' => DB::table('regulasi_syarat_mutu')
                ->distinct()
                ->count('negara_id'),
            'komoditasTerlaris' => $komoditasTerlaris
                ? $komoditasTerlaris->nama_produk
                : 'N/A',
        ];

        return view('public.komoditas', compact('produks', 'search', 'sort', 'stats'));
    }

    public function show($id)
    {
        $product = Product::query()->findOrFail($id);

        $regulasi = RegulasiSyaratMutu::with(['negara' => function ($q) {
            $q->select('id', 'nama_negara_id', 'kode_alpha2');
        }])
            ->select('id', 'produk_id', 'negara_id', 'slug', 'executive_summary')
            ->where('produk_id', $id)
            ->get()
            ->sortBy(fn ($item) => mb_strtolower($item->negara?->nama_negara_id ?? ''))
            ->values();

        $stats = ['totalNegara' => $regulasi->count()];

        return view('public.detail-komoditas', compact('product', 'regulasi', 'stats'));
    }

    public function showNegara($id, $slug)
    {
        $product = Product::query()->findOrFail($id);

        $regulasi = RegulasiSyaratMutu::with('negara')
            ->where('produk_id', $id)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.komoditas-negara-detail', compact('product', 'regulasi'));
    }
}
