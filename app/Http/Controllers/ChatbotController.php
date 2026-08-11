<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');

        // 2. API Key Custom Anda
        $apiKey = 'sk-Wt_BiIZUZ-sSwJOIIHLxqQ5TF06ZInpx';

        try {
            // 3. Request ke API Chatbot Indag Jatim
            $response = Http::withoutVerifying()
                ->timeout(15)
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $apiKey, // Format standar Bearer Token OpenAI
                    'indag-key'     => $apiKey,             // Header custom (berdasarkan kode Anda sebelumnya)
                ])
                ->post('https://chatbot.indagjatim.com/api/chat', [
                    // Format standar API Custom (bukan format Gemini)
                    'message' => $userMessage,
                    'prompt'  => $userMessage
                ]);

            // 4. Jika berhasil terhubung
            if ($response->successful()) {
                $responseData = $response->json();

                // Mencari jawaban dari berbagai format respon standar
                $aiReply = $responseData['reply'] 
                    ?? $responseData['response'] 
                    ?? $responseData['message'] 
                    ?? $responseData['data']
                    ?? null;

                // Jika ternyata API Indag menggunakan format hasil mirip OpenAI secara persis:
                if (!$aiReply && isset($responseData['choices'][0]['message']['content'])) {
                    $aiReply = $responseData['choices'][0]['message']['content'];
                }

                // Kembalikan ke Frontend
                if ($aiReply) {
                    return response()->json([
                        'status' => 'success',
                        'reply'  => nl2br(e($aiReply))
                    ]);
                }
            }

            // Jika gagal
            Log::error('API Chatbot Indag Error: ' . $response->body());
            throw new \Exception('Gagal mendapatkan balasan dari API Chatbot Indag.');

        } catch (\Exception $e) {
            Log::error('ChatbotController Exception: ' . $e->getMessage());
            return $this->fallbackResponse($userMessage);
        }
    }

    // Tampilan tombol WhatsApp jika API Mati/Error
    private function fallbackResponse($userMessage)
    {
        $waNumber = '6281234567890'; // Ubah ke nomor WA yang aktif
        $waMessage = 'Halo CS Jatim Melesat, saya butuh bantuan terkait: ' . $userMessage;
        $waLink = "https://wa.me/{$waNumber}?text=" . urlencode($waMessage);

        $replyHTML = "Maaf, sistem AI kami sedang tidak dapat merespon saat ini.<br><br>" .
            "Untuk informasi lebih lanjut, silakan hubungi Customer Service kami v  ia WhatsApp:<br><br>" .
            "<a href='{$waLink}' target='_blank' style='display:inline-flex; align-items:center; gap:6px; background:linear-gradient(135deg, #25D366 0%, #128C7E 100%); color:white; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:700; font-size:12px; margin-top:4px;'>" .
            "💬 Chat WhatsApp CS</a>";

        return response()->json([
            'status' => 'fallback',
            'reply'  => $replyHTML
        ]);
    }
}