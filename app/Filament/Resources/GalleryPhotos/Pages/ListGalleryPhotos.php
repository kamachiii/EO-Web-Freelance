<?php

namespace App\Filament\Resources\GalleryPhotos\Pages;

use App\Filament\Resources\GalleryPhotos\GalleryPhotoResource;
use App\Models\GalleryPhoto;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Model;

class ListGalleryPhotos extends ListRecords
{
    protected static string $resource = GalleryPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->modal()
                ->modalWidth(Width::FiveExtraLarge)
                ->createAnother(false)
                ->using(fn (array $data): Model => self::createPhotos($data)),
        ];
    }

    /**
     * Satu unggahan boleh berisi banyak foto: tiap foto menjadi satu baris
     * dengan keterangan dan pilihan yang sama.
     *
     * @param  array<string, mixed>  $data
     */
    public static function createPhotos(array $data): GalleryPhoto
    {
        $images = (array) ($data['images'] ?? []);
        unset($data['images']);

        $first = null;

        foreach (array_values($images) as $index => $image) {
            $photo = GalleryPhoto::create([...$data, 'image' => $image, 'sort_order' => ((int) ($data['sort_order'] ?? 0)) + $index]);
            $first ??= $photo;
        }

        return $first ?? new GalleryPhoto;
    }
}
