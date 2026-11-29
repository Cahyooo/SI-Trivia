<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TriviaGameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    public function start(Request $request, TriviaGameService $gameService): JsonResponse
    {
        $data = $request->validate([
            'nickname' => ['required', 'string', 'min:2', 'max:30'],
            'mode_minutes' => ['required', 'integer', Rule::in([1, 2])],
        ]);

        $nickname = trim($data['nickname']);

        if ($nickname === '') {
            return response()->json(['message' => 'Nickname tidak boleh kosong.'], 422);
        }

        $result = $gameService->start($nickname, (int) $data['mode_minutes']);

        return response()->json($result, 201);
    }

    public function show(string $publicId, TriviaGameService $gameService): JsonResponse
    {
        return response()->json($gameService->state($publicId));
    }

    public function answer(
        Request $request,
        string $publicId,
        TriviaGameService $gameService,
    ): JsonResponse {
        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'question_number' => ['required', 'integer', 'min:1'],
            'selected_option' => ['required', 'string', 'regex:/^[A-Da-d]$/'],
        ]);

        $result = $gameService->answer(
            $publicId,
            (int) $data['question_id'],
            (int) $data['question_number'],
            strtoupper($data['selected_option']),
        );

        if ($result['expired'] ?? false) {
            return response()->json($result, 409);
        }

        return response()->json($result);
    }

    public function finish(string $publicId, TriviaGameService $gameService): JsonResponse
    {
        return response()->json($gameService->finish($publicId));
    }
}
