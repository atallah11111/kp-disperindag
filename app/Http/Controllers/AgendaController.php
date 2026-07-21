<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;
use App\Models\Agenda; // Pastikan model dipanggil

class AgendaController extends Controller
{
    // Tampilkan data ke halaman Admin dari Database Lokal
    public function index()
    {
        $agendas = Agenda::all(); // Mengambil data dari tabel agendas
        
        return view('admin.agenda', compact('agendas'));
    }

    // Fungsi untuk menarik data dari Google Sheets ke Database
    public function syncFromSheets(GoogleSheetService $sheetService)
    {
        try {
            // Ambil data mentah dari Spreadsheet Service
            $sheetAgendas = $sheetService->getAllAgendas();

            // Lakukan perulangan untuk menyimpan atau memperbarui data
            foreach ($sheetAgendas as $item) {
                Agenda::updateOrCreate(
                    ['judul' => $item['Judul']], // Acuan pencarian agar tidak ada data ganda
                    [
                        'deskripsi' => $item['Deskripsi'] ?? '-',
                        'tanggal'   => $item['Tanggal'] ?? '-',
                        'bidang'    => $item['Bidang'] ?? 'Umum',
                    ]
                );
            }

            return redirect()->back()->with('success', 'Data agenda berhasil disinkronisasi dari Google Spreadsheet!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal sinkronisasi: ' . $e->getMessage());
        }
    }

    // Fungsi untuk Hapus Data
    public function destroy($id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return redirect()->back()->with('success', 'Agenda berhasil dihapus dari database lokal.');
    }
}