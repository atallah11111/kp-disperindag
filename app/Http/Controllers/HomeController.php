<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;

class HomeController extends Controller
{
    public function index(GoogleSheetService $sheetService)
    {
        // Ambil data dari sumber spreadsheet yang sama
        $allAgendas = $sheetService->getAgendas();

        // Ambil maksimal 3 data teratas untuk widget ringkasan di dashboard user
        $limitedAgendas = array_slice($allAgendas, 0, 5);

        return view('home', compact('limitedAgendas'));
    }
}