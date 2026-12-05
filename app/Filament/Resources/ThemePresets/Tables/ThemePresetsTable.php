<?php

namespace App\Filament\Resources\ThemePresets\Tables;

use App\Filament\Support\ResourceTable;
use App\Models\ThemePreset;
use App\Support\SeasonTheme;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ThemePresetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Tema')
                    ->description(fn (ThemePreset $record): ?string => $record->hint)
                    ->searchable()
                    ->sortable(),
                ColorColumn::make('bar')->label('Bilah'),
                ColorColumn::make('gold')->label('Aksen'),
                ColorColumn::make('c1')->label('1')->visibleFrom('md'),
                ColorColumn::make('c2')->label('2')->visibleFrom('md'),
                ColorColumn::make('c3')->label('3')->visibleFrom('md'),
                TextColumn::make('ornament')
                    ->label('Ornamen')
                    ->formatStateUsing(fn (string $state): string => SeasonTheme::ornamentChoices()[$state] ?? $state)
                    ->visibleFrom('lg'),
                TextColumn::make('usage')
                    ->label('Dipakai')
                    ->state(fn (ThemePreset $record): string => $record->usageCount().' musim'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->stackedOnMobile()
            ->recordUrl(null)
            ->recordActions(ResourceTable::recordActions(
                configureDelete: fn (DeleteAction $delete) => $delete->before(function (DeleteAction $action, ThemePreset $record): void {
                    if ($record->usageCount() === 0) {
                        return;
                    }

                    Notification::make()
                        ->danger()
                        ->title('Tema masih dipakai')
                        ->body('Ganti tema pada musim yang memakainya sebelum menghapus tema ini.')
                        ->send();

                    $action->cancel();
                }),
            ))
            ->emptyStateHeading('Belum ada tema')
            ->emptyStateDescription('Klik "Buat Tema musim" untuk menambah tema dengan warna sendiri.')
            ->emptyStateIcon(Heroicon::OutlinedSwatch);
    }
}
