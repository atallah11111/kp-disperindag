<?php

namespace App\Http\Controllers;

use App\Models\HsCodeData;
use App\Models\HsCodeSource;
use Illuminate\Http\Request;

class HsCodeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->query('per_page', 20);
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 20;
        }

        if ($search === '') {
            $results = HsCodeData::query()
                ->select('id', 'chapter_number', 'hs_code', 'uraian_barang', 'description_of_goods')
                ->whereRaw('1 = 0')
                ->paginate($perPage)
                ->appends(['search' => $search, 'per_page' => $perPage]);

            return view('public.cek-hs-code', compact('results', 'search', 'perPage'));
        }

        $results = HsCodeData::query()
            ->select('id', 'chapter_number', 'hs_code', 'uraian_barang', 'description_of_goods')
            ->where(function ($query) use ($search) {
                $query->where('hs_code', 'like', "%{$search}%")
                    ->orWhere('uraian_barang', 'like', "%{$search}%")
                    ->orWhere('description_of_goods', 'like', "%{$search}%");
            })
            ->paginate($perPage)
            ->appends(['search' => $search, 'per_page' => $perPage]);

        return view('public.cek-hs-code', compact('results', 'search', 'perPage'));
    }

    public function detail(Request $request, $id)
    {
        $row = HsCodeData::query()->findOrFail($id);

        $breadcrumb = [];
        if ($row->hierarchy_level > 0) {
            for ($level = $row->hierarchy_level - 1; $level >= 0; $level--) {
                $ancestor = HsCodeData::query()
                    ->where('chapter_number', $row->chapter_number)
                    ->where('hierarchy_level', $level)
                    ->where('is_heading', 1)
                    ->where('id', '<', $row->id)
                    ->orderByDesc('id')
                    ->first();

                if ($ancestor) {
                    $breadcrumb[$level] = $ancestor;
                }
            }
            ksort($breadcrumb);
        }

        $source = HsCodeSource::query()
            ->where('chapter_number', $row->chapter_number)
            ->select('section', 'chapter_number', 'chapter_title')
            ->first();

        return response()->json([
            'row' => $row,
            'breadcrumb' => array_values($breadcrumb),
            'source' => $source,
        ]);
    }
}
