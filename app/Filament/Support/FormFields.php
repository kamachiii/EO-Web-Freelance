<?php

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * Isian formulir admin yang dipakai berulang. Satu tempat supaya batas
 * ukuran foto, format, dan aturan slug tidak berbeda antar resource.
 */
final class FormFields
{
    public const IMAGE_MAX_KB = 4096;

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
                .'WebP/JPEG/PNG, maksimal '.(self::IMAGE_MAX_KB / 1024).' MB. '.$note
            ));

        return $directory === null ? $upload : $upload->directory($directory);
    }

    public static function slug(int $maxLength, string $helperText): TextInput
    {
        return TextInput::make('slug')
            ->label('Slug URL')
            ->required()
            ->maxLength($maxLength)
            ->alphaDash()
            ->unique(ignoreRecord: true)
            ->helperText($helperText);
    }

    /**
     * Isi slug dari judul hanya saat membuat data baru, supaya slug yang
     * sudah dipakai sebagai URL tidak berubah diam-diam saat judul diedit.
     */
    public static function autoSlug(): Closure
    {
        return function (string $operation, ?string $state, Set $set): void {
            if ($operation === 'create') {
                $set('slug', Str::slug((string) $state));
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
