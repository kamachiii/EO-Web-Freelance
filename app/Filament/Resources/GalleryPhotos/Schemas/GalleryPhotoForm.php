<?php

namespace App\Filament\Resources\GalleryPhotos\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use App\Models\Service;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Foto', Heroicon::OutlinedPhoto, [
                        // Saat membuat: boleh banyak foto sekaligus, tiap foto jadi satu baris.
                        FormFields::compress(FileUpload::make('images')
                            ->label('Foto (boleh banyak sekaligus)')
                            ->multiple()
                            ->maxFiles(30)
                            ->reorderable()
                            ->image()
                            ->disk('media')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->maxSize(FormFields::IMAGE_MAX_KB)
                            ->rules(['dimensions:min_width=800,min_height=600'])
                            ->required()
                            ->visibleOn('create')
                            ->columnSpanFull()
                            ->helperText('Minimal 800x600 px. WebP/JPEG/PNG, maksimal 10 MB per foto, sampai 30 foto sekali unggah. Foto otomatis dikecilkan dan dikompres. Di halaman galeri foto tampil utuh; di beranda dan halaman layanan dipotong ke rasio 4:3, jadi taruh objek utama di tengah.')),

                        FormFields::compress(FileUpload::make('image')
                            ->label('Foto')
                            ->image()
                            ->disk('media')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                            ->maxSize(FormFields::IMAGE_MAX_KB)
                            ->imageEditor()
                            ->rules(['dimensions:min_width=800,min_height=600'])
                            ->required()
                            ->visibleOn('edit')
                            ->columnSpanFull()
                            ->helperText('Minimal 800x600 px. WebP/JPEG/PNG, maksimal 10 MB. Foto otomatis dikecilkan dan dikompres.')),
                    ], 'Gunakan foto kegiatan asli klien atau foto stok berlisensi. Jangan memakai foto dari situs perusahaan lain.', 1),

                    FormLayout::tab('Keterangan', Heroicon::OutlinedPencilSquare, [
                        TextInput::make('caption')
                            ->label('Keterangan singkat')
                            ->maxLength(160)
                            ->helperText('Contoh: Outbound karyawan di Puncak, Maret 2026. Tampil di bawah foto.'),
                        TextInput::make('alt')
                            ->label('Teks alternatif')
                            ->maxLength(255)
                            ->helperText('Jelaskan isi foto untuk pembaca layar dan Google. Kosong = memakai keterangan.'),
                        Select::make('service_id')
                            ->label('Layanan terkait')
                            ->options(fn (): array => Service::query()->orderBy('sort_order')->pluck('name', 'id')->all())
                            ->native(false)
                            ->placeholder('Tidak terkait layanan tertentu')
                            ->columnSpanFull()
                            ->helperText('Foto tampil juga di halaman layanan ini dan bisa difilter di galeri.'),
                    ], 'Saat mengunggah banyak foto, isian ini berlaku untuk semuanya. Bisa diubah per foto setelahnya.'),

                    FormLayout::tab('Tampilan', Heroicon::OutlinedEye, [
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Tampilkan di beranda')
                            ->helperText('Foto bertanda ini masuk strip dokumentasi di beranda.'),
                        FormFields::sortOrder('Angka kecil tampil lebih dulu.'),
                    ]),
                ]),
            ]);
    }
}
