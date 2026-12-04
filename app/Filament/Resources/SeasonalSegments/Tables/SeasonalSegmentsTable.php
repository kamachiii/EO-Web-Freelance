<?php

namespace App\Filament\Resources\SeasonalSegments\Tables;

use App\Filament\Support\ResourceTable;
use App\Filament\Support\SeasonalConflict;
use App\Models\SeasonalSegment;
use App\Support\SeasonTheme;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SeasonalSegmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Musim')
                    ->description(fn (SeasonalSegment $record): string => $record->label)
                    ->searchable(['name', 'label'])
                    ->sortable(),
                TextColumn::make('theme')
                    ->label('Tema')
                    ->formatStateUsing(fn (?string $state): string => SeasonTheme::label($state) ?? 'Tanpa tema')
                    ->badge()
                    ->color(fn (?string $state): string => SeasonTheme::isValid($state) ? 'info' : 'gray')
                    ->toggleable(),
                TextColumn::make('period')
                    ->label('Periode')
                    ->state(fn (SeasonalSegment $record): string => $record->periodLabel())
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->color(fn (SeasonalSegment $record): string => $record->dateRangeLabel() ? 'gray' : 'warning')
                    ->sortable(['starts_at']),
                TextColumn::make('status_label')
                    ->label('Status')
                    ->state(fn (SeasonalSegment $record): string => $record->statusLabel())
                    ->badge()
                    ->color(fn (SeasonalSegment $record): string => $record->statusColor()),
                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->afterStateUpdated(function (SeasonalSegment $record, bool $state): void {
                        if ($state) {
                            SeasonalConflict::notify($record);
                        }
                    }),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('starts_at')
            ->reorderable('sort_order')
            ->stackedOnMobile()
            ->recordUrl(null)
            ->recordActions([
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->requiresConfirmation()
                    ->modalHeading('Duplikat musim')
                    ->modalDescription('Salinan dibuat nonaktif tanpa tanggal. Atur tanggal baru sebelum diaktifkan.')
                    ->action(function (SeasonalSegment $record): void {
                        $copy = $record->replicate();
                        $copy->name = Str::limit($record->name.' (salinan)', 120, '');
                        $copy->label = Str::limit($record->label.' (salinan)', 60, '');
                        $copy->starts_at = null;
                        $copy->ends_at = null;
                        $copy->period = null;
                        $copy->is_active = false;
                        $copy->sort_order = (int) SeasonalSegment::query()->max('sort_order') + 1;
                        $copy->save();

                        Notification::make()
                            ->success()
                            ->title('Musim diduplikat')
                            ->body('Salinan nonaktif sudah dibuat. Lengkapi tanggal dan kontennya.')
                            ->send();
                    }),
                Action::make('preview')
                    ->label('Pratinjau')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (SeasonalSegment $record): string => route('home', ['preview' => $record->id]))
                    ->openUrlInNewTab(),
                EditAction::make()
                    ->modal()
                    ->modalWidth(Width::FiveExtraLarge)
                    ->after(fn (SeasonalSegment $record) => SeasonalConflict::notify($record)),
                DeleteAction::make(),
            ])
            ->toolbarActions(ResourceTable::toolbarActions())
            ->emptyStateHeading('Belum ada musim')
            ->emptyStateDescription('Tambahkan musim pertama, lalu atur rentang tanggalnya lewat kalender.')
            ->emptyStateIcon(Heroicon::OutlinedCalendarDays);
    }
}
