<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Identitas', Heroicon::OutlinedIdentification, [
                        TextInput::make('name')
                            ->label('Nama layanan')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(FormFields::autoSlug()),
                        FormFields::slug(160, 'Dipakai di /layanan/{slug}. Tidak bisa diubah setelah dibuat karena memutus URL lama dan foto bawaan.')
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
                    ], 'Teks yang tampil di katalog dan halaman detail layanan.'),

                    FormLayout::tab('Rincian', Heroicon::OutlinedListBullet, [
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
                    ], 'Opsional. Isi hanya data yang sudah dipastikan bersama klien; bidang kosong tidak ditampilkan.'),

                    FormLayout::tab('Foto', Heroicon::OutlinedPhoto, [
                        FormFields::imageUpload('image_path', 'Foto', 'media', '16:10', 1200, 750, directory: 'services'),
                        TextInput::make('image_alt')
                            ->label('Alt text foto')
                            ->maxLength(160)
                            ->requiredWith('image_path')
                            ->helperText('Wajib jika foto diunggah. Jelaskan isi foto, jangan mengulang nama layanan.'),
                    ], 'Opsional. Foto unggahan menggantikan foto bawaan untuk layanan ini.'),

                    FormLayout::tab('Status', Heroicon::OutlinedCog6Tooth, [
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Layanan nonaktif tidak muncul di situs publik.'),
                        FormFields::sortOrder(),
                    ]),
                ]),
            ]);
    }
}
