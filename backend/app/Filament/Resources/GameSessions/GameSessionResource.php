<?php

namespace App\Filament\Resources\GameSessions;

use App\Filament\Resources\GameSessions\Pages\ListGameSessions;
use App\Models\GameSession;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GameSessionResource extends Resource
{
    protected static ?string $model = GameSession::class;

    public static function form(Schema $schema): Schema
    {
        // Game sessions are created only by the public game API.
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nickname')
                    ->label('Nickname')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('mode_minutes')
                    ->label('Mode')
                    ->formatStateUsing(fn (int $state): string => $state . ' Menit')
                    ->sortable(),
                TextColumn::make('score')
                    ->label('Skor')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'expired' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in_progress' => 'Sedang bermain',
                        'completed' => 'Selesai',
                        'expired' => 'Waktu habis',
                        default => ucfirst($state),
                    }),
                TextColumn::make('question_number')
                    ->label('Nomor soal berikutnya')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('started_at')
                    ->label('Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('completed_at')
                    ->label('Selesai')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('mode_minutes')
                    ->label('Mode permainan')
                    ->options([
                        1 => '1 Menit',
                        2 => '2 Menit',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'in_progress' => 'Sedang bermain',
                        'completed' => 'Selesai',
                        'expired' => 'Waktu habis',
                    ]),
            ])
            ->recordActions([
                DeleteAction::make()
                    ->label('Hapus skor')
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus skor terpilih'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        // Intentionally list-only: admins cannot manually create or edit scores.
        return [
            'index' => ListGameSessions::route('/'),
        ];
    }
}
