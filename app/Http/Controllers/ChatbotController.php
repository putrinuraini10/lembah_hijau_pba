<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function index() { return view('chatbot.index'); }

    public function sendMessage(Request $request)
    {
        $message = strtolower($request->message);
        $forbiddenKeywords = ['nasi uduk', 'nasi goreng', 'makanan luar', 'politik', 'berita umum'];

        foreach ($forbiddenKeywords as $word) {
            if (str_contains($message, $word)) {
                return response()->json(['reply' => 'Mohon maaf, saya hanya dapat membantu memberikan informasi seputar wisata Lembah Hijau Bandar Lampung.']);
            }
        }

        $apiKey = env('GROQ_API_KEY');
        try {
            $response = Http::timeout(60)->withToken($apiKey)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'system', 'content' => 'Anda adalah asisten resmi Lembah Hijau Bandar Lampung. Tugas Anda hanya menjawab pertanyaan seputar wahana, tiket, taman satwa, dan fasilitas Lembah Hijau. Jika pertanyaan di luar konteks tersebut, jawab dengan sopan bahwa Anda hanya melayani informasi wisata Lembah Hijau.'],
                    ['role' => 'user', 'content' => $request->message]
                ],
                'temperature' => 0.3
            ]);

            if ($response->successful()) {
                return response()->json(['reply' => $response->json()['choices'][0]['message']['content']]);
            }
            return response()->json(['reply' => 'Layanan sedang sibuk.'], 500);
        } catch (\Exception $e) {
            return response()->json(['reply' => 'Maaf, sedang ada kendala teknis.'], 500);
        }
    }
}