<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetService;
use App\Models\Agenda;
use Carbon\Carbon; // Tambahkan untuk format tanggal
use Illuminate\Support\Facades\Log; // Tambahkan untuk mencatat error

class AgendaController extends Controller
{
    // Tampilkan data ke halaman Admin dari Database Lokal
    public function index()
    {
        // 💡 PERBAIKAN: Gunakan pagination dan urutkan dari tanggal terbaru 
        // agar loading halaman tidak berat jika data sudah ratusan.
        $agendas = Agenda::orderBy('tanggal', 'desc')->paginate(10); 
        
        return view('admin.agenda', compact('agendas'));
    }

    // Fungsi untuk menarik data dari Google Sheets ke Database
    public function syncFromSheets(GoogleSheetService $sheetService)
    {
        try {
            // Ambil data mentah dari Spreadsheet Service
            $sheetAgendas = $sheetService->getAllAgendas();

            // 💡 PERBAIKAN: Cek apakah data dari Sheets kosong
            if (empty($sheetAgendas)) {
                return redirect()->back()->with('warning', 'Tidak ada data yang ditemukan di Google Spreadsheet.');
            }

            // Lakukan perulangan untuk menyimpan atau memperbarui data
            foreach ($sheetAgendas as $item) {
                // Lewati jika judul kosong (mencegah baris kosong di excel masuk ke DB)
                if (empty($item['Judul'])) {
                    continue; 
                }

                // 💡 PERBAIKAN: Format tanggal agar sesuai dengan standar database MySQL (Y-m-d)
                // Jika kosong, set menjadi null (pastikan kolom 'tanggal' di tabel DB boleh nullable)
                $tanggal = null;
                if (!empty($item['Tanggal'])) {
                    try {
                        $tanggal = Carbon::parse($item['Tanggal'])->format('Y-m-d');
                    } catch (\Exception $e) {
                        $tanggal = null; // Jika format di excel berantakan, set null
                    }
                }

                Agenda::updateOrCreate(
                    ['judul' => $item['Judul']], // Acuan pencarian agar tidak ada data ganda
                    [
                        'deskripsi' => $item['Deskripsi'] ?? '-',
                        'tanggal'   => $tanggal,
                        'bidang'    => $item['Bidang'] ?? 'Umum',
                    ]
                );
            }

            return redirect()->back()->with('success', 'Data agenda berhasil disinkronisasi dari Google Spreadsheet!');
            
        } catch (\Exception $e) {
            // 💡 PERBAIKAN: Log error ke file laravel.log agar mudah di-debug jika terjadi masalah
            Log::error('Gagal Sync Google Sheets: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Gagal sinkronisasi. Silakan coba lagi atau hubungi admin.');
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