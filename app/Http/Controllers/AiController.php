<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AiController extends Controller
{
    public function index()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('ai', compact('produks'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');
        $apiKey = Setting::get('gemini_api_key');

        if (!$apiKey) {
            return response()->json([
                'reply' => 'API Key belum dikonfigurasi oleh admin.',
                'recommended_ids' => [],
                'recommended_products' => []
            ]);
        }

        $produks = Produk::all();

        $daftarProdukStr = "";
        foreach ($produks as $p) {
            $daftarProdukStr .= "ID: {$p->id}, Nama: {$p->nama}, Harga: Rp{$p->harga}, Stok: {$p->stok}, Kategori: {$p->kategori}\n";
        }

        $systemPrompt = "Anda adalah Asisten AI Toko Bisnis Center sekolah. Tugas Anda adalah memberikan rekomendasi produk sekolah berdasarkan kebutuhan pembeli.\n" .
            "Berikut daftar produk yang tersedia di toko:\n" . $daftarProdukStr . "\n" .
            "Aturan wajib:\n" .
            "1. Jawab pesan pengguna dengan ramah, komunikatif, dan membantu dalam Bahasa Indonesia.\n" .
            "2. Pilih produk yang paling relevan dari daftar di atas.\n" .
            "3. Format jawaban HARUS dalam JSON VALID persis seperti ini: {\"reply\": \"teks balasan anda\", \"recommended_ids\": [1, 2], \"note\": \"catatan singkat\"}.\n" .
            "4. Jangan tambahkan teks markdown ```json atau teks lain di luar JSON tersebut.";

        try {
            $response = Http::post('https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $systemPrompt . "\n\nPesan Pengguna: " . $userMessage]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $textResult = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $cleanJson = trim(str_replace(['```json', '```'], '', $textResult));
                $parsed = json_decode($cleanJson, true);

                if (is_array($parsed) && isset($parsed['reply'])) {
                    $recIds = isset($parsed['recommended_ids']) && is_array($parsed['recommended_ids']) ? $parsed['recommended_ids'] : [];
                    $recProducts = $this->formatProducts($recIds);
                    $parsed['recommended_products'] = $recProducts;
                    return response()->json($parsed);
                }
            }
        } catch (\Exception $e) {
        }

        $matchingIds = [];
        foreach ($produks as $p) {
            if (str_contains(strtolower($p->nama), strtolower($userMessage)) || str_contains(strtolower($p->kategori), strtolower($userMessage))) {
                $matchingIds[] = $p->id;
            }
        }
        if (empty($matchingIds) && count($produks) > 0) {
            $matchingIds = $produks->pluck('id')->take(3)->toArray();
        }

        return response()->json([
            'reply' => 'Berikut adalah beberapa rekomendasi produk peralatan sekolah yang sesuai dari katalog Bisnis Center.',
            'recommended_ids' => $matchingIds,
            'note' => 'Sistem Rekomendasi Toko',
            'recommended_products' => $this->formatProducts($matchingIds)
        ]);
    }

    private function formatProducts(array $ids)
    {
        return Produk::whereIn('id', $ids)->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'harga' => $p->harga,
                'harga_formatted' => 'Rp ' . number_format($p->harga, 0, ',', '.'),
                'kategori' => $p->kategori,
                'stok' => $p->stok,
                'foto_url' => $p->foto ? Storage::url($p->foto) : asset('assets/images/placeholder-alattulis.png')
            ];
        });
    }
}
