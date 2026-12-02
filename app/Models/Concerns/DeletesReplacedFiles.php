<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Hapus berkas unggahan lama saat diganti atau saat barisnya dihapus, supaya
 * foto tidak menumpuk di disk. Model menyebut kolom berkasnya lewat
 * `fileFields()` dan boleh mengecualikan berkas bawaan lewat `isReplaceableFile()`.
 *
 * @phpstan-require-extends Model
 */
trait DeletesReplacedFiles
{
    /**
     * Kolom berkas dan disk tempat berkas itu disimpan.
     *
     * @return array<string, string>
     */
    abstract protected static function fileFields(): array;

    /**
     * Berkas bawaan di public/images tidak boleh ikut terhapus.
     */
    protected static function isReplaceableFile(string $field, string $path): bool
    {
        return true;
    }

    protected static function bootDeletesReplacedFiles(): void
    {
        static::updated(function (Model $model): void {
            foreach (static::fileFields() as $field => $disk) {
                $old = $model->getOriginal($field);

                if ($old && $old !== $model->{$field} && static::isReplaceableFile($field, $old)) {
                    Storage::disk($disk)->delete($old);
                }
            }
        });

        static::deleted(function (Model $model): void {
            foreach (static::fileFields() as $field => $disk) {
                $path = $model->{$field};

                if ($path && static::isReplaceableFile($field, $path)) {
                    Storage::disk($disk)->delete($path);
                }
            }
        });
    }
}
