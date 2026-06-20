<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiRecipeParser
{
    /**
     * @return array<int, array{name: string, quantity: float, unit: string}>
     */
    public function parse(string $recipeText): array
    {
        $apiKey = config('services.gemini.key');

        if (! $apiKey) {
            throw new RuntimeException('Gemini API key belum dikonfigurasi.');
        }

        try {
            $response = Http::timeout(25)
                ->withQueryParameters(['key' => $apiKey])
                ->post(
                    sprintf(
                        'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
                        config('services.gemini.model')
                    ),
                    $this->payload($recipeText)
                );
        } catch (ConnectionException) {
            throw new RuntimeException('Gemini tidak dapat dihubungi. Coba lagi.');
        }

        if ($response->failed()) {
            report(new RuntimeException('Gemini API error: '.$response->status()));

            throw new RuntimeException('Gemini gagal memproses resep. Periksa konfigurasi API.');
        }

        $jsonText = $response->json('candidates.0.content.parts.0.text');
        $parsed = is_string($jsonText) ? json_decode($jsonText, true) : null;

        if (! is_array($parsed['ingredients'] ?? null)) {
            throw new RuntimeException('Format resep dari Gemini tidak valid. Coba perjelas tulisan.');
        }

        return $parsed['ingredients'];
    }

    private function payload(string $recipeText): array
    {
        return [
            'system_instruction' => [
                'parts' => [[
                    'text' => 'Anda adalah parser resep UMKM. Ambil hanya bahan, jumlah, dan satuannya. '
                        .'Standarkan kg ke gram dan liter ke ml. Gunakan nama bahan yang ringkas.',
                ]],
            ],
            'contents' => [[
                'role' => 'user',
                'parts' => [['text' => $recipeText]],
            ]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'responseJsonSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'ingredients' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'object',
                                'properties' => [
                                    'name' => ['type' => 'string'],
                                    'quantity' => ['type' => 'number'],
                                    'unit' => [
                                        'type' => 'string',
                                        'enum' => ['gram', 'ml', 'pcs'],
                                    ],
                                ],
                                'required' => ['name', 'quantity', 'unit'],
                            ],
                        ],
                    ],
                    'required' => ['ingredients'],
                ],
            ],
        ];
    }
}
