<?php

namespace App\Filament\Resources\SeasonalSegments\Schemas;

use App\Filament\Support\FormFields;
use App\Models\Service;
use App\Support\SeasonTheme;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SeasonalSegmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas musim')
                    ->description('Nama ini dipakai di panel. Label publik hanya tampil setelah disetujui klien.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama internal')
                            ->required()
                            ->maxLength(120)
                            ->helperText('Contoh: Ramadan 2027, Study Tour Sekolah, Year-End Gathering.'),
                        TextInput::make('label')
                            ->label('Label publik')
                            ->required()
                            ->maxLength(60)
                            ->helperText('Maksimal 60 karakter. Contoh: Musim Study Tour Sekolah. Jangan aktifkan sebelum label disetujui.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Tema tampilan')
                    ->description('Saat musim ini berjalan, situs berganti suasana: bilah pengumuman, warna aksen, dan ornamen. Logo, judul, dan menu tidak berubah. Pratinjau: buka alamat situs mana pun dengan ?preview=ID musim saat masuk sebagai admin.')
                    ->schema([
                        Select::make('theme')
                            ->label('Tema')
                            ->options(SeasonTheme::options())
                            ->placeholder('Tanpa tema')
                            ->native(false)
                            ->helperText('Kosongkan bila musim ini tidak perlu dekorasi.'),
                        Select::make('theme_intensity')
                            ->label('Intensitas dekorasi')
                            ->options(SeasonTheme::intensities())
                            ->default(SeasonTheme::INTENSITY_SUBTLE)
                            ->required()
                            ->native(false)
                            ->helperText('Halus cocok untuk hampir semua musim. Penuh menambah untaian ornamen dan gerak lembut.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Jadwal musim')
                    ->description('Pilih rentang tanggal dari kalender. Jika dua musim aktif bertumpuk, sistem hanya menampilkan satu dan memberi peringatan setelah disimpan.')
                    ->schema([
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
                            ->helperText('Boleh dikosongkan jika musim belum punya batas akhir.'),
                        TextInput::make('period')
                            ->label('Label periode')
                            ->maxLength(120)
                            ->helperText('Kosongkan untuk memakai rentang tanggal otomatis, misalnya "08 Feb 2027 – 09 Mar 2027".'),
                        FormFields::sortOrder('Musim dengan urutan lebih kecil tampil lebih dulu di tabel.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Sorotan publik')
                    ->description('Label menjadi eyebrow di hero. Sub-headline menggantikan teks hero. Tombol utama memakai label dan kebutuhan awal formulir. Judul, deskripsi, dan program unggulan tampil di band sorotan.')
                    ->schema([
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
                            ->helperText('Maksimal 180 karakter. Menggantikan sub-headline banner di hero. Kosongkan untuk memakai teks banner.'),
                        Textarea::make('spotlight_description')
                            ->label('Deskripsi sorotan')
                            ->rows(3)
                            ->maxLength(240)
                            ->columnSpanFull()
                            ->helperText('Maksimal 240 karakter. Satu paragraf pendek untuk band sorotan. Jangan mengarang promo, harga, atau kuota.'),
                        TagsInput::make('audiences')
                            ->label('Cocok untuk')
                            ->placeholder('Ketik lalu Enter')
                            ->rules(['array', 'max:6'])
                            ->helperText('Maksimal 6. Contoh: Kantor, Guru, Siswa, Jamaah masjid, Keluarga. Tampil sebagai penanda di band sorotan agar pengunjung merasa momen ini untuk mereka.')
                            ->columnSpanFull(),
                        Textarea::make('whatsapp_message')
                            ->label('Kebutuhan awal di formulir')
                            ->rows(2)
                            ->maxLength(240)
                            ->columnSpanFull()
                            ->helperText('Tombol utama membuka formulir Kontak dengan teks ini sudah terisi di kolom Kebutuhan. Pengunjung boleh mengubahnya. Contoh: Kami ingin bukber kantor untuk sekitar 50 orang.'),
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
                            ->helperText('Pilih 2 sampai 6 layanan. Urutan pilihan mengikuti urutan klik. Musim bertema menampilkannya sebagai carousel yang bisa digeser; tanpa tema tampil sebagai daftar bernomor. Layanan nonaktif tidak tampil di situs.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible()
                    ->collapsed(),

                Section::make('Status')
                    ->schema([
                        TextInput::make('priority')
                            ->label('Prioritas')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->helperText('Jika tanggal bertumpuk, angka terbesar yang tampil.'),
                        Toggle::make('is_active')
                            ->label('Aktifkan musim')
                            ->default(false)
                            ->extraAttributes(['aria-label' => 'Aktifkan musim'])
                            ->helperText('Hanya musim aktif dan berada dalam rentang tanggal yang tampil di situs.'),
                        Textarea::make('internal_notes')
                            ->label('Catatan internal')
                            ->rows(2)
                            ->columnSpanFull()
                            ->helperText('Tidak pernah tampil di situs. Catatan ini terpisah dari deskripsi sorotan publik.'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->collapsible(),
            ]);
    }
}
