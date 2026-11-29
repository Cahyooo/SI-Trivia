<?php

namespace App\Services;

use App\Models\GameAnswer;
use App\Models\GameSession;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TriviaGameService
{
    private const DIFFICULTIES = ['easy', 'medium', 'hard'];

    public function start(string $nickname, int $modeMinutes): array
    {
        return DB::transaction(function () use ($nickname, $modeMinutes): array {
            // Require at least one active question in each tier so a session
            // can progress through the agreed Easy -> Medium -> Hard sequence.
            foreach (self::DIFFICULTIES as $difficulty) {
                $exists = Question::query()
                    ->where('difficulty', $difficulty)
                    ->where('is_active', true)
                    ->exists();

                if (! $exists) {
                    abort(422, "Belum ada soal aktif untuk difficulty: {$difficulty}.");
                }
            }

            $now = now();

            $session = GameSession::create([
                'public_id' => (string) Str::uuid(),
                'nickname' => trim($nickname),
                'mode_minutes' => $modeMinutes,
                'score' => 0,
                'status' => 'in_progress',
                'question_number' => 1,
                'started_at' => $now,
                'ends_at' => $now->copy()->addMinutes($modeMinutes),
            ]);

            $question = $this->pickQuestionForNumber(1, $session);
            $session->update(['current_question_id' => $question->id]);
            $session->refresh();

            return [
                'session' => $this->sessionPayload($session),
                'question' => $this->questionPayload($question, 1),
            ];
        });
    }

    public function state(string $publicId): array
    {
        return DB::transaction(function () use ($publicId): array {
            /** @var GameSession $session */
            $session = GameSession::query()
                ->where('public_id', $publicId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($session->status === 'in_progress' && now()->greaterThanOrEqualTo($session->ends_at)) {
                $this->markExpired($session);
                $session->refresh();
            }

            $question = null;

            if ($session->status === 'in_progress') {
                $question = $session->currentQuestion()->first();

                // An admin may have deleted or deactivated the current question.
                // Replace it with another question from the same difficulty tier.
                if (! $question || ! $question->is_active) {
                    $question = $this->pickQuestionForNumber((int) $session->question_number, $session);
                    $session->current_question_id = $question->id;
                    $session->save();
                    $session->refresh();
                }
            }

            return [
                'session' => $this->sessionPayload($session),
                'question' => $question
                    ? $this->questionPayload($question, (int) $session->question_number)
                    : null,
            ];
        });
    }

    public function answer(string $publicId, int $questionId, int $questionNumber, string $selectedOption): array
    {
        return DB::transaction(function () use ($publicId, $questionId, $questionNumber, $selectedOption): array {
            /** @var GameSession $session */
            $session = GameSession::query()
                ->where('public_id', $publicId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($session->status !== 'in_progress') {
                abort(409, 'Sesi permainan ini sudah berakhir.');
            }

            if (now()->greaterThanOrEqualTo($session->ends_at)) {
                $this->markExpired($session);

                return [
                    'expired' => true,
                    'message' => 'Waktu permainan sudah habis.',
                    'session' => $this->sessionPayload($session->refresh()),
                    'next_question' => null,
                ];
            }

            if ((int) $session->question_number !== $questionNumber || (int) $session->current_question_id !== $questionId) {
                abort(409, 'Pertanyaan ini bukan pertanyaan aktif. Refresh state permainan.');
            }

            /** @var Question $question */
            $question = Question::query()->findOrFail($questionId);

            if (! $question->is_active) {
                abort(409, 'Pertanyaan sudah dinonaktifkan oleh admin.');
            }

            $questionNumber = (int) $session->question_number;
            $isCorrect = strtoupper($selectedOption) === $question->correct_option;
            $points = $isCorrect ? $this->pointsForDifficulty($question->difficulty) : 0;

            GameAnswer::create([
                'game_session_id' => $session->id,
                'question_id' => $question->id,
                'question_number' => $questionNumber,
                'question_text_snapshot' => $question->question_text,
                'selected_option' => strtoupper($selectedOption),
                'is_correct' => $isCorrect,
                'points_awarded' => $points,
                'answered_at' => now(),
            ]);

            $session->score += $points;
            $session->question_number++;

            $nextQuestion = $this->pickQuestionForNumber((int) $session->question_number, $session);
            $session->current_question_id = $nextQuestion->id;
            $session->save();

            return [
                'expired' => false,
                'result' => [
                    'is_correct' => $isCorrect,
                    'points_awarded' => $points,
                    'difficulty' => $question->difficulty,
                ],
                'session' => $this->sessionPayload($session->refresh()),
                'next_question' => $this->questionPayload($nextQuestion, (int) $session->question_number),
            ];
        });
    }

    public function finish(string $publicId): array
    {
        return DB::transaction(function () use ($publicId): array {
            /** @var GameSession $session */
            $session = GameSession::query()
                ->where('public_id', $publicId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($session->status === 'in_progress' && now()->lessThan($session->ends_at)) {
                abort(409, 'Waktu permainan di server belum habis. Gunakan ends_at sebagai acuan timer.');
            }

            if ($session->status === 'in_progress') {
                $this->markExpired($session);
            }

            return ['session' => $this->sessionPayload($session->refresh())];
        });
    }

    private function pickQuestionForNumber(int $questionNumber, GameSession $session): Question
    {
        $difficulty = $this->difficultyForQuestionNumber($questionNumber);

        $baseQuery = Question::query()
            ->where('difficulty', $difficulty)
            ->where('is_active', true);

        $usedQuestionIds = $session->answers()
            ->whereNotNull('question_id')
            ->pluck('question_id')
            ->all();

        $question = (clone $baseQuery)
            ->when(
                $usedQuestionIds !== [],
                fn ($query) => $query->whereNotIn('id', $usedQuestionIds),
            )
            ->inRandomOrder()
            ->first();

        // Reuse questions only after all active questions in the tier have
        // appeared once during this game session.
        return $question ?? $baseQuery->inRandomOrder()->firstOrFail();
    }

    private function difficultyForQuestionNumber(int $questionNumber): string
    {
        return match (true) {
            $questionNumber <= 5 => 'easy',
            $questionNumber <= 10 => 'medium',
            default => 'hard',
        };
    }

    private function pointsForDifficulty(string $difficulty): int
    {
        return match ($difficulty) {
            'easy' => 10,
            'medium' => 20,
            'hard' => 50,
            default => 0,
        };
    }

    private function markExpired(GameSession $session): void
    {
        $session->status = 'expired';
        $session->completed_at = now();
        $session->current_question_id = null;
        $session->save();
    }

    private function sessionPayload(GameSession $session): array
    {
        $remainingSeconds = max(0, $session->ends_at->getTimestamp() - now()->getTimestamp());

        return [
            'id' => $session->public_id,
            'nickname' => $session->nickname,
            'mode_minutes' => $session->mode_minutes,
            'score' => $session->score,
            'status' => $session->status,
            'question_number' => $session->question_number,
            'started_at' => $session->started_at?->toIso8601String(),
            'ends_at' => $session->ends_at?->toIso8601String(),
            'remaining_seconds' => $remainingSeconds,
        ];
    }

    private function questionPayload(Question $question, int $questionNumber): array
    {
        return [
            'id' => $question->id,
            'number' => $questionNumber,
            'difficulty' => $question->difficulty,
            'points_if_correct' => $this->pointsForDifficulty($question->difficulty),
            'question_text' => $question->question_text,
            'options' => [
                'A' => $question->option_a,
                'B' => $question->option_b,
                'C' => $question->option_c,
                'D' => $question->option_d,
            ],
            // Never return correct_option to the player API.
        ];
    }
}
