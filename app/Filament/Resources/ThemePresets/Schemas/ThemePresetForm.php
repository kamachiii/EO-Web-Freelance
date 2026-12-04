<?php

namespace App\Filament\Resources\ThemePresets\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use App\Support\SeasonTheme;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ThemePresetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.forms.theme-preview')
                    ->viewData(fn (Get $get): array => [
                        'name' => $get('name'),
                        'bar' => $get('bar'),
                        'gold' => $get('gold'),
                        'c1' => $get('c1'),
                        'c2' => $get('c2'),
                        'c3' => $get('c3'),
                        'ornament' => $get('ornament'),
                        'strip' => $get('strip'),
                    ])
                    ->columnSpanFull(),

                FormLayout::tabs([
                    FormLayout::tab('Identitas', Heroicon::OutlinedIdentification, [
                        ...FormFields::titleWithSlug(
                            'name',
                            'Nama tema',
                            60,
                            20,
                            'Kode pendek (maksimal 20 karakter). Tidak bisa diubah setelah dibuat karena dipakai musim.',
                            'Tampil di pemilih tema dan tabel musim.',
                            lockSlugOnEdit: true,
                            slugName: 'key',
                            slugLabel: 'Kode tema',
                        ),
                        TextInput::make('hint')
                            ->label('Keterangan singkat')
                            ->maxLength(80)
                            ->columnSpanFull()
                            ->helperText('Satu baris di bawah nama pada kartu pemilih. Contoh: Lentera dan bulan sabit.'),
                    ], 'Nama dan kode tema. Pratinjau di atas langsung berubah saat kamu mengisi.'),

                    FormLayout::tab('Warna', Heroicon::OutlinedSwatch, [
                        self::color('bar', 'Warna bilah', 'Latar bilah musim di atas header dan warna cahaya hero.'),
                        self::color('gold', 'Warna aksen', 'Titik bilah, garis emas, dan benang ornamen.'),
                        self::color('c1', 'Ornamen 1', 'Warna utama ornamen.'),
                        self::color('c2', 'Ornamen 2', 'Warna kedua ornamen.'),
                        self::color('c3', 'Ornamen 3', 'Warna ketiga ornamen.'),
                    ], 'Pakai warna yang kontras dengan teks putih di bilah. Tombol utama situs tetap oranye.'),

                    FormLayout::tab('Ornamen', Heroicon::OutlinedSparkles, [
                        Select::make('ornament')
                            ->label('Set ornamen hero')
                            ->options(SeasonTheme::ornamentChoices())
                            ->required()
                            ->native(false)
                            ->live()
                            ->helperText('Hiasan gantung di sudut hero.'),
                        Select::make('strip')
                            ->label('Pola untaian')
                            ->options(SeasonTheme::stripChoices())
                            ->required()
                            ->native(false)
                            ->live()
                            ->helperText('Garis hias di bawah bilah, hanya pada intensitas Penuh.'),
                    ], 'Bentuk hiasan dipilih dari set yang tersedia; warnanya mengikuti tab Warna.'),
                ]),
            ]);
    }

    private static function color(string $name, string $label, string $help): ColorPicker
    {
        return ColorPicker::make($name)
            ->label($label)
            ->required()
            ->live()
            ->regex('/^#[0-9a-fA-F]{6}$/')
            ->helperText($help);
    }
}
