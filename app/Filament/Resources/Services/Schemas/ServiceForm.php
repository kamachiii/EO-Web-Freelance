<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\FormFields;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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
                            ->afterStateUpdated(FormFields::autoSlug()),
                        FormFields::slug(160, 'Dipakai di /layanan/{slug}. Tidak bisa diubah setelah layanan dibuat karena memutus URL lama dan foto bawaan layanan.')
                            ->disabledOn('edit'),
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

                Section::make('Rincian program')
                    ->description('Opsional. Tampil di halaman detail layanan. Isi hanya data yang sudah dipastikan bersama klien; bidang kosong tidak ditampilkan.')
                    ->schema([
                        TagsInput::make('activities')
                            ->label('Aktivitas dalam program')
                            ->helperText('Tekan Enter setelah setiap aktivitas. Tampil sebagai daftar bernomor.')
                            ->columnSpanFull(),
                        TextInput::make('duration')
                            ->label('Durasi')
                            ->maxLength(120),
                        TextInput::make('capacity')
                            ->label('Kapasitas peserta')
                            ->maxLength(120),
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->maxLength(160)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible(),

                Section::make('Foto layanan')
                    ->description('Opsional. Foto unggahan menggantikan foto bawaan untuk layanan ini.')
                    ->schema([
                        FormFields::imageUpload('image_path', 'Foto', 'media', '16:10', 1200, 750, directory: 'services'),
                        TextInput::make('image_alt')
                            ->label('Alt text foto')
                            ->maxLength(160)
                            ->requiredWith('image_path')
                            ->helperText('Wajib jika foto diunggah. Jelaskan isi foto, jangan mengulang nama layanan.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Status')
                    ->schema([
                        FormFields::sortOrder(),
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
