<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\BpsIndikator;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $currentYear = now()->year;
        $candidateYears = range($currentYear, $currentYear - 4); // 5 tahun terakhir dari sekarang

        $years = BpsIndikator::query()
            ->where('indikator', 'ekspor')
            ->whereIn('tahun', $candidateYears)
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

        $allRows = BpsIndikator::query()
            ->where('indikator', 'ekspor')
            ->whereIn('tahun', $years)
            ->whereIn('kategori', $categories)
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get(['tahun', 'kategori', 'bulan', 'nilai'])
            ->groupBy('tahun');

        $allYearsChartData = [];

        foreach ($years as $year) {
            $yearRows = $allRows->get($year, collect());
            $maxMonth = $yearRows->max('bulan') ?? 0;
            $labels = $maxMonth ? range(1, $maxMonth) : [];
            $datasets = [];

            foreach ($categories as $category) {
                $values = $yearRows->where('kategori', $category)->keyBy('bulan');

                $datasets[$category] = collect($labels)
                    ->map(fn ($month) => (float) ($values[$month]->nilai ?? 0))
                    ->all();
            }

            $allYearsChartData[$year] = compact('labels', 'datasets');
        }

        $chartData = $allYearsChartData[$latestYear] ?? [
            'labels' => [],
            'datasets' => collect($categories)->mapWithKeys(fn ($category) => [$category => []])->all(),
        ];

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
            'allYearsChartData',
            'limitedAgendas'
        ));
    }
}
