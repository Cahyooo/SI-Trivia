<?php

namespace App\Filament\Widgets;

use App\Models\GameSession;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestGameSessions extends BaseWidget
{
    protected static ?string $heading = 'Permainan Terbaru';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(GameSession::query()->latest('created_at'))
            ->columns([
                TextColumn::make('nickname')
                    ->label('Nickname')
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('mode_minutes')
                    ->label('Mode')
                    ->formatStateUsing(fn (int $state): string => $state . ' Menit')
                    ->badge()
                    ->color('info'),

                TextColumn::make('score')
                    ->label('Skor')
                    ->numeric()
                    ->sortable()
                    ->weight('semibold'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in_progress' => 'Sedang bermain',
                        'completed' => 'Selesai',
                        'expired' => 'Waktu habis',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'expired' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Waktu bermain')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5]);
    }
}
