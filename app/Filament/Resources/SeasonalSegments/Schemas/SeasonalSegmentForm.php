<?php

namespace App\Filament\Resources\SeasonalSegments\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use App\Models\Service;
use App\Support\SeasonTheme;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SeasonalSegmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Musim', Heroicon::OutlinedCalendarDays, [
                        TextInput::make('name')
                            ->label('Nama internal')
                            ->required()
                            ->maxLength(120)
                            ->helperText('Contoh: Ramadan 2027, Year-End Gathering. Hanya tampil di panel.'),
                        TextInput::make('label')
                            ->label('Label publik')
                            ->required()
                            ->maxLength(60)
                            ->helperText('Maksimal 60 karakter. Tampil di bilah musim. Jangan aktifkan sebelum disetujui klien.'),
                        DatePicker::make('starts_at')
                            ->label('Tanggal mulai')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->placeholder('Pilih tanggal')
                            ->weekStartsOnMonday()
                            ->closeOnDateSelection()
                            ->helperText('Boleh dikosongkan jika musim sudah berjalan.'),
                        DatePicker::make('ends_at')
                            ->label('Tanggal selesai')
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->placeholder('Pilih tanggal')
                            ->weekStartsOnMonday()
                            ->closeOnDateSelection()
                            ->minDate(fn (Get $get): ?string => $get('starts_at'))
                            ->afterOrEqual('starts_at')
                            ->validationMessages([
                                'after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                            ])
                            ->helperText('Boleh dikosongkan jika belum ada batas akhir.'),
                        TextInput::make('period')
                            ->label('Label periode')
                            ->maxLength(120)
                            ->columnSpanFull()
                            ->helperText('Kosongkan untuk memakai rentang tanggal otomatis, misalnya "08 Feb 2027 - 09 Mar 2027".'),
                    ], 'Nama, label, dan tanggal berjalannya musim. Jika dua musim aktif bertumpuk, hanya satu yang tampil dan sistem memberi peringatan setelah disimpan.'),

                    FormLayout::tab('Tema', Heroicon::OutlinedSparkles, [
                        ViewField::make('theme')
                            ->label('Pilih tema')
                            ->view('filament.forms.season-theme-picker')
                            ->columnSpanFull(),
                        ToggleButtons::make('theme_intensity')
                            ->label('Intensitas dekorasi')
                            ->options(SeasonTheme::intensityLabels())
                            ->icons([
                                SeasonTheme::INTENSITY_SUBTLE => Heroicon::OutlinedSun,
                                SeasonTheme::INTENSITY_FULL => Heroicon::OutlinedSparkles,
                                SeasonTheme::INTENSITY_OFF => Heroicon::OutlinedNoSymbol,
                            ])
                            ->default(SeasonTheme::INTENSITY_SUBTLE)
                            ->required()
                            ->inline()
                            ->grouped()
                            ->columnSpanFull()
                            ->helperText('Halus: bilah, warna aksen, satu ornamen di hero. Penuh: ditambah untaian ornamen dan gerak lembut. Mati: tanpa dekorasi, hanya teks sorotan.'),
                    ], 'Saat musim berjalan, situs berganti suasana. Logo, judul, dan menu tidak berubah. Pratinjau: buka situs dengan ?preview=ID musim saat masuk sebagai admin.', 1),

                    FormLayout::tab('Sorotan', Heroicon::OutlinedMegaphone, [
                        TextInput::make('spotlight_title')
                            ->label('Judul sorotan')
                            ->maxLength(160)
                            ->helperText('Kosongkan untuk memakai label publik.'),
                        TextInput::make('cta_label')
                            ->label('Label tombol utama')
                            ->maxLength(80)
                            ->helperText('Kosongkan untuk "Konsultasi Gratis Sekarang".'),
                        Textarea::make('hero_subheadline')
                            ->label('Sub-headline hero')
                            ->rows(2)
                            ->maxLength(180)
                            ->columnSpanFull()
                            ->helperText('Maksimal 180 karakter. Menggantikan teks di bawah judul hero.'),
                        Textarea::make('spotlight_description')
                            ->label('Deskripsi sorotan')
                            ->rows(3)
                            ->maxLength(240)
                            ->columnSpanFull()
                            ->helperText('Maksimal 240 karakter. Jangan mengarang promo, harga, atau kuota.'),
                        TagsInput::make('audiences')
                            ->label('Cocok untuk')
                            ->placeholder('Ketik lalu Enter')
                            ->rules(['array', 'max:6'])
                            ->helperText('Maksimal 6. Contoh: Kantor, Guru, Siswa, Keluarga.')
                            ->columnSpanFull(),
                        Textarea::make('whatsapp_message')
                            ->label('Kebutuhan awal di formulir')
                            ->rows(2)
                            ->maxLength(240)
                            ->columnSpanFull()
                            ->helperText('Terisi otomatis di kolom Kebutuhan formulir Kontak. Contoh: Kami ingin bukber kantor untuk sekitar 50 orang.'),
                    ], 'Teks yang dilihat pengunjung di hero dan band sorotan selama musim berjalan.'),

                    FormLayout::tab('Program', Heroicon::OutlinedRectangleStack, [
                        Select::make('featured_service_ids')
                            ->label('Program unggulan')
                            ->multiple()
                            ->options(fn (): array => Service::query()
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (Service $service): array => [$service->id => $service->name.($service->is_active ? '' : ' (nonaktif)')])
                                ->all())
                            ->maxItems(6)
                            ->minItems(fn (Get $get): ?int => filled($get('featured_service_ids')) ? 2 : null)
                            ->searchable()
                            ->columnSpanFull()
                            ->helperText('Pilih 2 sampai 6 layanan. Musim bertema menampilkannya sebagai carousel; tanpa tema sebagai daftar bernomor. Layanan nonaktif tidak tampil.'),
                    ], 'Layanan yang disorot selama musim ini.', 1),

                    FormLayout::tab('Status', Heroicon::OutlinedCog6Tooth, [
                        Toggle::make('is_active')
                            ->label('Aktifkan musim')
                            ->default(false)
                            ->extraAttributes(['aria-label' => 'Aktifkan musim'])
                            ->helperText('Hanya musim aktif dan dalam rentang tanggal yang tampil di situs.'),
                        TextInput::make('priority')
                            ->label('Prioritas')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->helperText('Jika tanggal bertumpuk, angka terbesar yang tampil.'),
                        FormFields::sortOrder('Urutan lebih kecil tampil lebih dulu di tabel.'),
                        Textarea::make('internal_notes')
                            ->label('Catatan internal')
                            ->rows(2)
                            ->columnSpanFull()
                            ->helperText('Tidak pernah tampil di situs.'),
                    ], 'Kapan musim dianggap berjalan dan bagaimana ia bersaing dengan musim lain.'),
                ]),
            ]);
    }
}
