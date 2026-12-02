<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use App\Filament\Support\FormFields;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi event')
                    ->description('Data ini dipakai di galeri portofolio. Kosongkan bagian yang belum diketahui.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(160)
                            ->live(onBlur: true)
                            ->afterStateUpdated(FormFields::autoSlug())
                            ->helperText('Contoh: Gathering Tahunan Perusahaan.'),
                        FormFields::slug(180, 'Dipakai di /portofolio/{slug}. Ubah hanya jika perlu.'),
                        TextInput::make('client_name')
                            ->label('Nama klien')
                            ->maxLength(160)
                            ->helperText('Isi hanya jika klien mengizinkan namanya tampil.'),
                        DatePicker::make('event_date')
                            ->label('Tanggal event')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->placeholder('Pilih tanggal')
                            ->weekStartsOnMonday()
                            ->closeOnDateSelection(),
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->maxLength(160)
                            ->helperText('Contoh: Bandung, Jawa Barat.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Media dan cerita')
                    ->schema([
                        FormFields::imageUpload('image', 'Foto utama', 'media', '16:9', 1200, 675, directory: 'portfolio', note: 'Jangan pakai foto tanpa izin klien.'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText('Ceritakan kebutuhan klien dan solusi yang diberikan. Jangan mengarang angka peserta atau hasil.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Status')
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Sorot di beranda')
                            ->default(false)
                            ->helperText('Hanya jika portofolio ini layak tampil paling depan.'),
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(false)
                            ->helperText('Biarkan nonaktif sampai foto dan izin klien siap.'),
                        FormFields::sortOrder('Angka lebih kecil tampil lebih dulu.'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
