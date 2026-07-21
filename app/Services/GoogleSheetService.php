<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class GoogleSheetService
{
    // 1. Mengambil SEMUA data tanpa filter tanggal (Untuk Halaman Admin)
    public function getAllAgendas()
    {
        return Cache::remember('google_sheets_all_agendas', 600, function () {
            $agendas = [];
            $csvUrl = 'https://docs.google.com/spreadsheets/d/1vDbO8f0p6w0yqyeWMj_pcIrblczV3zUsZH8YIJEb5Qc/export?format=csv';

            try {
                $response = Http::withoutVerifying()->get($csvUrl);

                if ($response->successful()) {
                    if (str_contains($response->body(), '<!DOCTYPE html>')) {
                        return [];
                    }

                    $lines = explode("\n", $response->body());
                    
                    foreach ($lines as $index => $line) {
                        if ($index < 7) continue;

                        $row = str_getcsv($line);

                        $tanggal = isset($row[8]) ? trim($row[8]) : '';
                        $bidang  = isset($row[9]) ? trim($row[9]) : '';
                        $nama    = isset($row[10]) ? trim($row[10]) : '';
                        $desk    = isset($row[11]) ? trim($row[11]) : '';

                        if (!empty($nama)) {
                            $agendas[] = [
                                'Tanggal'   => $tanggal,
                                'Bidang'    => $bidang,
                                'Judul'     => $nama,
                                'Deskripsi' => $desk,
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                $agendas = [];
            }

            return $agendas;
        });
    }

    // 2. Hanya mengambil data yang BELUM LEWAT (Untuk Dashboard Publik User)
    public function getActiveAgendas()
    {
        $all = $this->getAllAgendas();
        $filtered = [];
        $today = Carbon::today();

        foreach ($all as $item) {
            try {
                $cleanDateStr = trim(explode('-', $item['Tanggal'])[0]);
                $agendaDate = Carbon::parse($cleanDateStr);

                if ($agendaDate->greaterThanOrEqualTo($today)) {
                    $filtered[] = $item + ['ParsedDate' => $agendaDate];
                }
            } catch (\Exception $e) {
                // Jika gagal parse tanggal, abaikan di dashboard publik
            }
        }

        // Urutkan dari yang terdekat
        usort($filtered, function ($a, $b) {
            return $a['ParsedDate'] <=> $b['ParsedDate'];
        });

        return $filtered;
    }
}