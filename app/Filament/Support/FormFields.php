<?php

namespace App\Filament\Support;

use App\Support\ImageOptimizer;
use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Isian formulir admin yang dipakai berulang. Satu tempat supaya batas
 * ukuran foto, format, dan aturan slug tidak berbeda antar resource.
 */
final class FormFields
{
    /** Batas unggahan mentah; foto dikompres otomatis sebelum disimpan. */
    public const IMAGE_MAX_KB = 10240;

    /**
     * Unggah foto WebP/JPEG/PNG dengan rasio terkunci dan dimensi minimum.
     * `$note` ditambahkan ke teks bantuan, misalnya soal izin foto.
     */
    public static function imageUpload(
        string $name,
        string $label,
        string $disk,
        string $ratio,
        int $minWidth,
        int $minHeight,
        ?string $directory = null,
        ?string $note = null,
    ): FileUpload {
        $upload = FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk($disk)
            ->visibility('public')
            ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
            ->maxSize(self::IMAGE_MAX_KB)
            ->imageEditor()
            ->imageAspectRatio($ratio)
            ->automaticallyCropImagesToAspectRatio()
            ->rules(["dimensions:min_width={$minWidth},min_height={$minHeight}"])
            ->helperText(trim(
                "Rasio {$ratio}, minimal {$minWidth}x{$minHeight} px. Foto dipotong otomatis ke {$ratio}. "
                .'WebP/JPEG/PNG, maksimal '.(self::IMAGE_MAX_KB / 1024).' MB; otomatis dikecilkan dan dikompres. '.$note
            ));

        $upload = $directory === null ? $upload : $upload->directory($directory);

        return self::compress($upload);
    }

    /**
     * Simpan foto sebagai WebP yang sudah dikecilkan (sisi terpanjang maksimal
     * ImageOptimizer::MAX_EDGE). Bila foto tidak bisa diproses, foto asli disimpan.
     */
    public static function compress(FileUpload $upload): FileUpload
    {
        return $upload->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file): ?string {
            $webp = $file->exists() ? ImageOptimizer::optimize((string) $file->get()) : null;

            if ($webp === null) {
                return $component->saveUploadedFile($file);
            }

            $path = trim($component->getDirectory().'/'.Str::random(40).'.webp', '/');
            $component->getDisk()->put($path, $webp, $component->getVisibility() === 'public' ? 'public' : []);

            return $path;
        });
    }

    public static function slug(int $maxLength, string $helperText, string $name = 'slug', string $label = 'Slug URL'): TextInput
    {
        return TextInput::make($name)
            ->label($label)
            ->required()
            ->maxLength($maxLength)
            ->alphaDash()
            ->unique(ignoreRecord: true)
            ->helperText($helperText);
    }

    /**
     * Judul dengan slug otomatis: pasangan isian yang dipakai berulang.
     * Slug terkunci saat ubah bila $lockSlugOnEdit, karena sudah jadi URL.
     *
     * @return array<int, TextInput>
     */
    public static function titleWithSlug(
        string $name,
        string $label,
        int $maxLength,
        int $slugMaxLength,
        string $slugHelp,
        ?string $titleHelp = null,
        bool $lockSlugOnEdit = false,
        string $slugName = 'slug',
        string $slugLabel = 'Slug URL',
    ): array {
        $slug = self::slug($slugMaxLength, $slugHelp, $slugName, $slugLabel);

        if ($lockSlugOnEdit) {
            $slug->disabledOn('edit');
        }

        return [
            TextInput::make($name)
                ->label($label)
                ->required()
                ->maxLength($maxLength)
                ->live(onBlur: true)
                ->afterStateUpdated(self::autoSlug($slugName))
                ->helperText($titleHelp),
            $slug,
        ];
    }

    /**
     * Isi slug dari judul hanya saat membuat data baru, supaya slug yang
     * sudah dipakai sebagai URL tidak berubah diam-diam saat judul diedit.
     */
    public static function autoSlug(string $slugName = 'slug'): Closure
    {
        return function (string $operation, ?string $state, Set $set) use ($slugName): void {
            if ($operation === 'create') {
                $set($slugName, Str::slug((string) $state));
            }
        };
    }

    public static function sortOrder(?string $helperText = null): TextInput
    {
        $input = TextInput::make('sort_order')
            ->label('Urutan')
            ->numeric()
            ->integer()
            ->minValue(0)
            ->default(0)
            ->required();

        return $helperText === null ? $input : $input->helperText($helperText);
    }
}
