<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\GamesTrendChart;
use App\Filament\Widgets\LatestGameSessions;
use App\Filament\Widgets\TriviaStatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'SI Trivia Overview';

    public function getWidgets(): array
    {
        return [
            TriviaStatsOverview::class,
            GamesTrendChart::class,
            LatestGameSessions::class,
        ];
    }

    public function getColumns(): int | array
    {
        return [
            'md' => 1,
            'xl' => 2,
        ];
    }
}
