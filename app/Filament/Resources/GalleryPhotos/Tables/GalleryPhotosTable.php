<?php

namespace App\Filament\Resources\GalleryPhotos\Tables;

use App\Filament\Support\ResourceTable;
use App\Models\Service;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleryPhotosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('media')
                    ->imageHeight(56)
                    ->imageWidth(75),
                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->placeholder('Tanpa keterangan')
                    ->limit(48)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('service.name')
                    ->label('Layanan')
                    ->placeholder('-')
                    ->visibleFrom('md'),
                ToggleColumn::make('is_featured')
                    ->label('Beranda'),
                ToggleColumn::make('is_active')
                    ->label('Tampil'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('service_id')
                    ->label('Layanan')
                    ->options(fn (): array => Service::query()->orderBy('sort_order')->pluck('name', 'id')->all()),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->stackedOnMobile()
            ->recordUrl(null)
            ->recordActions(ResourceTable::recordActions())
            ->toolbarActions(ResourceTable::toolbarActions())
            ->emptyStateHeading('Belum ada foto')
            ->emptyStateDescription('Klik "Buat Foto" untuk mengunggah foto dokumentasi. Galeri baru muncul di situs setelah ada foto aktif.')
            ->emptyStateIcon(Heroicon::OutlinedPhoto);
    }
}
