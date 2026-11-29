<?php

namespace Tests\Feature;

use App\Models\GameSession;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TriviaGameApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createQuestion('easy', 'Soal Easy', 'A');
        $this->createQuestion('medium', 'Soal Medium', 'B');
        $this->createQuestion('hard', 'Soal Hard', 'C');
    }

    public function test_game_progresses_through_difficulty_tiers_and_scores_on_server(): void
    {
        $start = $this->postJson('/api/v1/games/start', [
            'nickname' => 'Tester',
            'mode_minutes' => 1,
        ])->assertCreated();

        $publicId = $start->json('session.id');
        $question = $start->json('question');

        $this->assertSame('easy', $question['difficulty']);
        $this->assertSame(10, $question['points_if_correct']);
        $this->assertArrayNotHasKey('correct_option', $question);

        // Answer questions 1–5: the next question must still be Easy until
        // question 6 is requested. One question per tier is enough because
        // the backend only reuses it after the tier pool has been exhausted.
        for ($number = 1; $number <= 5; $number++) {
            $response = $this->postJson("/api/v1/games/{$publicId}/answer", [
                'question_id' => $question['id'],
                'question_number' => $number,
                'selected_option' => 'A',
            ])->assertOk();

            $this->assertSame(10, $response->json('result.points_awarded'));
            $question = $response->json('next_question');
        }

        $this->assertSame(6, $question['number']);
        $this->assertSame('medium', $question['difficulty']);
        $this->assertSame(20, $question['points_if_correct']);

        // Questions 6–10 must be Medium, each worth 20 points.
        for ($number = 6; $number <= 10; $number++) {
            $response = $this->postJson("/api/v1/games/{$publicId}/answer", [
                'question_id' => $question['id'],
                'question_number' => $number,
                'selected_option' => 'B',
            ])->assertOk();

            $this->assertSame(20, $response->json('result.points_awarded'));
            $question = $response->json('next_question');
        }

        $this->assertSame(11, $question['number']);
        $this->assertSame('hard', $question['difficulty']);
        $this->assertSame(50, $question['points_if_correct']);

        $hardAnswer = $this->postJson("/api/v1/games/{$publicId}/answer", [
            'question_id' => $question['id'],
            'question_number' => 11,
            'selected_option' => 'C',
        ])->assertOk();

        $this->assertSame(50, $hardAnswer->json('result.points_awarded'));
        $this->assertSame(200, $hardAnswer->json('session.score'));

        // A stale answer cannot be replayed, even if a question ID is reused.
        $currentQuestion = $hardAnswer->json('next_question');
        $this->postJson("/api/v1/games/{$publicId}/answer", [
            'question_id' => $currentQuestion['id'],
            'question_number' => 11,
            'selected_option' => 'C',
        ])->assertStatus(409);
    }

    public function test_expired_session_is_listed_on_the_matching_leaderboard(): void
    {
        $start = $this->postJson('/api/v1/games/start', [
            'nickname' => 'Top Player',
            'mode_minutes' => 2,
        ])->assertCreated();

        $publicId = $start->json('session.id');
        $session = GameSession::query()->where('public_id', $publicId)->firstOrFail();
        $session->update(['score' => 80, 'ends_at' => now()->subSecond()]);

        $this->postJson("/api/v1/games/{$publicId}/finish")
            ->assertOk()
            ->assertJsonPath('session.status', 'expired');

        $this->getJson('/api/v1/leaderboard?mode_minutes=2')
            ->assertOk()
            ->assertJsonPath('data.0.nickname', 'Top Player')
            ->assertJsonPath('data.0.score', 80);

        $this->getJson('/api/v1/leaderboard?mode_minutes=1')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    private function createQuestion(string $difficulty, string $text, string $correctOption): void
    {
        Question::create([
            'question_text' => $text,
            'option_a' => 'Option A',
            'option_b' => 'Option B',
            'option_c' => 'Option C',
            'option_d' => 'Option D',
            'correct_option' => $correctOption,
            'difficulty' => $difficulty,
            'is_active' => true,
        ]);
    }
}
