<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Event', Heroicon::OutlinedCalendarDays, [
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
                            ->columnSpanFull()
                            ->helperText('Contoh: Bandung, Jawa Barat.'),
                    ], 'Data ini dipakai di galeri portofolio. Kosongkan bagian yang belum diketahui.'),

                    FormLayout::tab('Media dan cerita', Heroicon::OutlinedPhoto, [
                        FormFields::imageUpload('image', 'Foto utama', 'media', '16:9', 1200, 675, directory: 'portfolio', note: 'Jangan pakai foto tanpa izin klien.')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText('Ceritakan kebutuhan klien dan solusi yang diberikan. Jangan mengarang angka peserta atau hasil.'),
                    ]),

                    FormLayout::tab('Status', Heroicon::OutlinedCog6Tooth, [
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(false)
                            ->helperText('Biarkan nonaktif sampai foto dan izin klien siap.'),
                        Toggle::make('is_featured')
                            ->label('Sorot di beranda')
                            ->default(false)
                            ->helperText('Hanya jika portofolio ini layak tampil paling depan.'),
                        FormFields::sortOrder('Angka lebih kecil tampil lebih dulu.'),
                    ]),
                ]),
            ]);
    }
}
