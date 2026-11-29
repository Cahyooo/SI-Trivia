<?php

namespace App\Filament\Widgets;

use App\Models\GameSession;
use App\Models\Question;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TriviaStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalQuestions = Question::query()->count();
        $activeQuestions = Question::query()->where('is_active', true)->count();
        $uniquePlayers = GameSession::query()->distinct()->count('nickname');
        $topScore = GameSession::query()->max('score') ?? 0;

        return [
            Stat::make('Total Permainan', number_format(GameSession::query()->count()))
                ->description('Seluruh sesi permainan')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('primary'),

            Stat::make('Pemain Unik', number_format($uniquePlayers))
                ->description('Berdasarkan nickname')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Soal Aktif', number_format($activeQuestions))
                ->description("Dari {$totalQuestions} soal di bank soal")
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('success'),

            Stat::make('Skor Tertinggi', number_format((int) $topScore))
                ->description('Poin tertinggi yang pernah dicapai')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('warning'),
        ];
    }
}
