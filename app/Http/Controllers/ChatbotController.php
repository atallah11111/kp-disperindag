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

        try {

            $client = Http::baseUrl(config('services.chatbot.base_url'))
                ->withHeaders([
                    'X-API-Key' => config('services.chatbot.api_key'), // Header auth yang dipakai bot
                    'Accept'    => 'application/json',
                ])
                ->timeout((int) config('services.chatbot.timeout', 60))
                ->asJson();

            if (!config('services.chatbot.verify_ssl', true)) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post('/api/chat', [
                'message' => $userMessage,

            ]);

            if (!$response->successful()) {
                Log::error('API Chatbot Indag Error: ' . $response->status() . ' - ' . $response->body());
                throw new \Exception('Gagal mendapatkan balasan dari API Chatbot Indag.');
            }

            $data = $response->json() ?? [];

            if (empty($data['ok']) || !array_key_exists('answer', $data)) {
                Log::error('API Chatbot Indag respons tidak valid: ' . $response->body());
                throw new \Exception('Respons chatbot tidak valid.');
            }

            $answer = (string) ($data['answer'] ?? '');
            $source = (string) ($data['source'] ?? '');

            if ($source === 'wa' && !empty($data['wa_link'])) {
                $replyHTML = nl2br(e($answer))
                    . "<br><br><a href=\"" . e($data['wa_link']) . "\" target=\"_blank\" "
                    . "style=\"display:inline-flex; align-items:center; gap:6px; background:linear-gradient(135deg, #25D366 0%, #128C7E 100%); color:white; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:700; font-size:12px; box-shadow:0 4px 10px rgba(37,211,102,0.3); margin-top:4px;\">"
                    . "💬 Chat WhatsApp CS</a>";

                return response()->json([
                    'status' => 'success',
                    'reply'  => $replyHTML,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'reply'  => nl2br(e($answer)),
            ]);

        } catch (\Exception $e) {
            Log::error('ChatbotController Exception: ' . $e->getMessage());
            return $this->fallbackResponse($userMessage);
        }
    }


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