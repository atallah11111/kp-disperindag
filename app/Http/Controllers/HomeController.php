<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\BpsIndikator;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $years = BpsIndikator::query()
            ->where('indikator', 'ekspor')
            ->where('tahun', '>=', 2022)
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $latestYear = BpsIndikator::where('indikator', 'ekspor')->max('tahun');
        $categories = ['total', 'migas', 'non_migas'];
        $latestMonth = $latestYear
            ? BpsIndikator::where('indikator', 'ekspor')->where('tahun', $latestYear)->max('bulan')
            : null;

        $currentValues = collect();
        $previousValues = collect();

        if ($latestYear && $latestMonth) {
            $currentValues = BpsIndikator::query()
                ->where('indikator', 'ekspor')
                ->where('tahun', $latestYear)
                ->whereIn('kategori', $categories)
                ->whereBetween('bulan', [1, $latestMonth])
                ->selectRaw('kategori, SUM(nilai) as nilai')
                ->groupBy('kategori')
                ->pluck('nilai', 'kategori');

            $previousValues = BpsIndikator::query()
                ->where('indikator', 'ekspor')
                ->where('tahun', $latestYear - 1)
                ->whereIn('kategori', $categories)
                ->whereBetween('bulan', [1, $latestMonth])
                ->selectRaw('kategori, SUM(nilai) as nilai')
                ->groupBy('kategori')
                ->pluck('nilai', 'kategori');
        }

        $exportStats = collect($categories)->mapWithKeys(function ($category) use ($currentValues, $previousValues) {
            $current = (float) ($currentValues[$category] ?? 0);
            $previous = (float) ($previousValues[$category] ?? 0);

            return [$category => [
                'current' => $current,
                'previous' => $previous,
                'growth' => $previous != 0 ? (($current - $previous) / $previous) * 100 : null,
            ]];
        });

        $chartData = [
            'labels' => $latestMonth ? range(1, $latestMonth) : [],
            'datasets' => collect($categories)->mapWithKeys(fn ($category) => [$category => []])->all(),
        ];

        if ($latestYear && $latestMonth) {
            $chartRows = BpsIndikator::query()
                ->where('indikator', 'ekspor')
                ->where('tahun', $latestYear)
                ->whereIn('kategori', $categories)
                ->whereBetween('bulan', [1, $latestMonth])
                ->orderBy('bulan')
                ->get(['kategori', 'bulan', 'nilai']);

            foreach ($categories as $category) {
                $values = $chartRows->where('kategori', $category)->keyBy('bulan');

                $chartData['datasets'][$category] = collect($chartData['labels'])
                    ->map(fn ($month) => (float) ($values[$month]->nilai ?? 0))
                    ->all();
            }
        }

        $limitedAgendas = Agenda::all()
            ->filter(function ($agenda) {
                try {
                    return Carbon::parse($agenda->tanggal)->startOfDay() >= Carbon::today();
                } catch (\Exception) {
                    return false;
                }
            })
            ->sortBy(function ($agenda) {
                try {
                    return Carbon::parse($agenda->tanggal)->timestamp;
                } catch (\Exception) {
                    return PHP_INT_MAX;
                }
            })
            ->take(4);

        return view('public.dashboard', compact(
            'years',
            'latestYear',
            'latestMonth',
            'exportStats',
            'chartData',
            'limitedAgendas'
        ));
    }
}
