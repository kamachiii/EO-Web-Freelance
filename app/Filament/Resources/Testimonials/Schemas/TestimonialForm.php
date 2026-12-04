<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Testimoni', Heroicon::OutlinedChatBubbleLeftRight, [
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('role')
                            ->label('Jabatan dan instansi')
                            ->maxLength(160)
                            ->helperText('Contoh: Ketua Panitia, PT Contoh Nusantara.'),
                        Textarea::make('quote')
                            ->label('Kutipan')
                            ->required()
                            ->rows(4)
                            ->maxLength(1000)
                            ->columnSpanFull()
                            ->helperText('Salin apa adanya dari klien. Jangan mengarang atau memperhalus tanpa izin.'),
                        Select::make('rating')
                            ->label('Penilaian')
                            ->options([
                                5 => '5 - Sangat puas',
                                4 => '4 - Puas',
                                3 => '3 - Cukup',
                                2 => '2 - Kurang',
                                1 => '1 - Tidak puas',
                            ])
                            ->native(false)
                            ->placeholder('Belum dinilai')
                            ->helperText('Kosongkan jika klien tidak memberi penilaian.'),
                    ], 'Hanya testimoni asli dari klien yang boleh diaktifkan.'),

                    FormLayout::tab('Status', Heroicon::OutlinedCog6Tooth, [
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(false)
                            ->helperText('Aktifkan hanya setelah klien menyetujui teks dan namanya.'),
                        Toggle::make('is_featured')
                            ->label('Sorot di beranda')
                            ->default(false),
                        FormFields::sortOrder(),
                    ]),
                ]),
            ]);
    }
}
