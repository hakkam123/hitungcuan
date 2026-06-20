<?php

namespace App\Http\Controllers;

use App\Services\GeminiRecipeParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AiRecipeController extends Controller
{
    public function __invoke(Request $request, GeminiRecipeParser $parser): JsonResponse
    {
        $validated = $request->validate([
            'recipe_text' => ['required', 'string', 'max:3000'],
        ]);

        if (! $request->user()->consumeAiQuota()) {
            return response()->json([
                'message' => 'Kuota AI gratis bulan ini habis. Yuk upgrade ke Premium!',
            ], 403);
        }

        try {
            return response()->json([
                'ingredients' => $parser->parse($validated['recipe_text']),
            ]);
        } catch (RuntimeException $exception) {
            $request->user()->refundAiQuota();

            return response()->json(['message' => $exception->getMessage()], 502);
        }
    }
}
