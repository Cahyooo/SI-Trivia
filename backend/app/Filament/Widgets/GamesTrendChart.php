<?php

namespace App\Filament\Widgets;

use App\Models\GameSession;
use Filament\Widgets\ChartWidget;

class GamesTrendChart extends ChartWidget
{
    protected ?string $heading = 'Aktivitas Permainan';

    protected ?string $description = 'Jumlah sesi permainan dalam 7 hari terakhir.';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $startDate = now()->subDays(6)->startOfDay();

        $totalsByDate = GameSession::query()
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as activity_date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'activity_date');

        $labels = [];
        $data = [];

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = now()->subDays($daysAgo);
            $dateKey = $date->toDateString();

            $weekdayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            $labels[] = $weekdayLabels[$date->dayOfWeek] . ' ' . $date->format('d/m');
            $data[] = (int) ($totalsByDate[$dateKey] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Permainan',
                    'data' => $data,
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
