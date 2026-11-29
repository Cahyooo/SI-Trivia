<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaderboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mode_minutes' => ['required', 'integer', Rule::in([1, 2])],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $modeMinutes = (int) $data['mode_minutes'];
        $limit = (int) ($data['limit'] ?? 10);

        $entries = GameSession::query()
            ->where('mode_minutes', $modeMinutes)
            ->whereIn('status', ['completed', 'expired'])
            ->orderByDesc('score')
            ->orderBy('completed_at')
            ->limit($limit)
            ->get(['id', 'nickname', 'mode_minutes', 'score', 'completed_at'])
            ->values()
            ->map(fn (GameSession $session, int $index): array => [
                'rank' => $index + 1,
                'nickname' => $session->nickname,
                'mode_minutes' => $session->mode_minutes,
                'score' => $session->score,
                'completed_at' => $session->completed_at?->toIso8601String(),
            ]);

        return response()->json([
            'mode_minutes' => $modeMinutes,
            'data' => $entries,
        ]);
    }
}
