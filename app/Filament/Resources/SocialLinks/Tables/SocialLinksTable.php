<?php

namespace App\Filament\Resources\SocialLinks\Tables;

use App\Filament\Support\ResourceTable;
use App\Models\SocialLink;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class SocialLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('platform')
                    ->label('Platform')
                    ->formatStateUsing(fn (string $state): string => SocialLink::PLATFORMS[$state] ?? $state)
                    ->sortable(),
                TextColumn::make('url')
                    ->label('Tautan')
                    ->limit(48)
                    ->url(fn (SocialLink $record): string => $record->url, shouldOpenInNewTab: true)
                    ->visibleFrom('md'),
                ToggleColumn::make('is_active')
                    ->label('Tampil'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->stackedOnMobile()
            ->recordUrl(null)
            ->recordActions(ResourceTable::recordActions())
            ->toolbarActions(ResourceTable::toolbarActions())
            ->emptyStateHeading('Belum ada akun sosial media')
            ->emptyStateDescription('Klik "Buat Akun sosial media" untuk memasukkan tautan Instagram, TikTok, dan lainnya saat akunnya sudah ada.')
            ->emptyStateIcon(Heroicon::OutlinedLink);
    }
}
