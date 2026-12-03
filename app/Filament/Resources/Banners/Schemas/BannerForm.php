<?php

namespace App\Filament\Resources\Banners\Schemas;

use App\Filament\Support\FormFields;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Foto hero')
                    ->description('Foto ini tampil di beranda. Gunakan foto asli klien setelah tersedia.')
                    ->schema([
                        FormFields::imageUpload('image_desktop', 'Foto desktop', 'hero', '6:5', 1200, 1000),
                        FormFields::imageUpload('image_mobile', 'Foto mobile', 'hero', '7:4', 1400, 800),
                        TextInput::make('image_alt')
                            ->label('Teks alternatif foto')
                            ->maxLength(255)
                            ->required(fn (Get $get): bool => filled($get('image_desktop')) || filled($get('image_mobile')))
                            ->columnSpanFull()
                            ->helperText('Jelaskan isi foto untuk pembaca layar dan mesin pencari.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Teks dan status')
                    ->description('Kosongkan teks jika ingin memakai teks bawaan situs.')
                    ->schema([
                        TextInput::make('seasonal_label')
                            ->label('Label musim')
                            ->maxLength(160)
                            ->helperText('Contoh: Musim Study Tour Sekolah. Kosongkan jika bukan kampanye musiman.'),
                        FormFields::sortOrder(),
                        Textarea::make('subheadline')
                            ->label('Sub-headline')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull()
                            ->helperText('Menggantikan sub-headline bawaan di hero. Kosongkan untuk memakai teks bawaan.'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Banner aktif yang berfoto bergantian di beranda (maksimal 6, sesuai urutan). Teks dan label hero memakai banner dengan urutan terkecil.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
