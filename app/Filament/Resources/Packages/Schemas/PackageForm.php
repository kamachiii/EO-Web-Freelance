<?php

namespace App\Filament\Resources\Packages\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Identitas', Heroicon::OutlinedIdentification, [
                        TextInput::make('name')
                            ->label('Nama paket')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(FormFields::autoSlug()),
                        FormFields::slug(160, 'Dipakai di /paket/{slug}.'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull()
                            ->helperText('Jelaskan isi paket tanpa menjanjikan yang belum disepakati klien.'),
                        TextInput::make('price_label')
                            ->label('Label harga')
                            ->maxLength(80)
                            ->columnSpanFull()
                            ->helperText('Isi teks seperti "Hubungi kami" selama harga resmi belum ada. Jangan mengarang angka.'),
                    ]),

                    FormLayout::tab('Isi paket', Heroicon::OutlinedListBullet, [
                        TagsInput::make('features')
                            ->label('Poin layanan')
                            ->placeholder('Tambah poin, lalu tekan Enter')
                            ->helperText('Tekan Enter setelah setiap poin. Contoh: Dokumentasi foto dan video.')
                            ->columnSpanFull(),
                    ], null, 1),

                    FormLayout::tab('Status', Heroicon::OutlinedCog6Tooth, [
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(false)
                            ->helperText('Paket nonaktif tetap tersimpan tapi tidak tampil di situs.'),
                        Toggle::make('is_featured')
                            ->label('Sorot di beranda')
                            ->default(false),
                        FormFields::sortOrder(),
                    ]),
                ]),
            ]);
    }
}
