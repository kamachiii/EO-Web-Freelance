<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas layanan')
                    ->description('Teks ini tampil di katalog dan halaman detail layanan.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama layanan')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(160)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Dipakai di /layanan/{slug}. Ubah hanya jika perlu karena URL lama bisa rusak.'),
                        Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->required()
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull()
                            ->helperText('Tampil di daftar layanan dan ringkasan beranda.'),
                        Textarea::make('description')
                            ->label('Deskripsi lengkap')
                            ->rows(5)
                            ->columnSpanFull()
                            ->helperText('Tampil di halaman detail layanan.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Foto layanan')
                    ->description('Opsional. Foto unggahan menggantikan foto bawaan untuk layanan ini.')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Foto')
                            ->image()
                            ->disk('media')
                            ->directory('services')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->maxSize(4096)
                            ->imageEditor()
                            ->imageAspectRatio('16:10')
                            ->automaticallyCropImagesToAspectRatio()
                            ->rules(['dimensions:min_width=1200,min_height=750'])
                            ->helperText('Rasio 16:10, minimal 1200x750 px. WebP/JPEG/PNG, maksimal 4 MB.'),
                        TextInput::make('image_alt')
                            ->label('Alt text foto')
                            ->maxLength(160)
                            ->rules(['required_with:image_path'])
                            ->helperText('Wajib jika foto diunggah. Jelaskan isi foto, jangan mengulang nama layanan.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Status')
                    ->schema([
                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Layanan nonaktif tidak muncul di situs publik.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
