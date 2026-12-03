<?php

namespace App\Console\Commands;

use App\Models\Banner;
use App\Models\GalleryPhoto;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Service;
use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Hanya tampilkan perkiraan hemat, tanpa mengubah apa pun}';

    protected $description = 'Kecilkan dan kompres foto unggahan lama menjadi WebP';

    /**
     * Kolom foto unggahan admin: model => [kolom => disk].
     *
     * @var array<class-string<Model>, array<string, string>>
     */
    private const TARGETS = [
        Banner::class => ['image_desktop' => 'hero', 'image_mobile' => 'hero'],
        Service::class => ['image_path' => 'media'],
        PortfolioItem::class => ['image' => 'media'],
        Post::class => ['cover_image' => 'media'],
        GalleryPhoto::class => ['image' => 'media'],
    ];

    /**
     * Foto bawaan situs yang tidak boleh diubah.
     *
     * @var list<string>
     */
    private const BUNDLED = ['hero-desktop.webp', 'hero-mobile.webp'];

    public function handle(): int
    {
        if (! ImageOptimizer::isAvailable()) {
            $this->error('Ekstensi GD dengan dukungan WebP belum aktif (php-gd).');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $changed = 0;
        $saved = 0;

        foreach (self::TARGETS as $model => $fields) {
            foreach ($model::query()->get() as $record) {
                foreach ($fields as $field => $disk) {
                    $path = $record->{$field};

                    if (! $path || str_starts_with($path, 'images/') || in_array($path, self::BUNDLED, true)) {
                        continue;
                    }

                    $storage = Storage::disk($disk);

                    if (! $storage->exists($path)) {
                        continue;
                    }

                    $original = $storage->get($path);
                    $webp = ImageOptimizer::optimize($original);

                    if ($webp === null) {
                        continue;
                    }

                    $gain = strlen($original) - strlen($webp);
                    $this->line(sprintf('%s #%s %s: %s -> %s', class_basename($model), $record->getKey(), $field, $this->size(strlen($original)), $this->size(strlen($webp))));

                    $changed++;
                    $saved += $gain;

                    if ($dryRun) {
                        continue;
                    }

                    $directory = trim(dirname($path), '.');
                    $newPath = trim($directory.'/'.Str::random(40).'.webp', '/');
                    $storage->put($newPath, $webp, 'public');

                    // Pembaruan model ikut menghapus berkas lama (DeletesReplacedFiles).
                    $record->update([$field => $newPath]);
                }
            }
        }

        $this->info(sprintf('%s %d foto, hemat %s.', $dryRun ? 'Bisa dikompres:' : 'Dikompres:', $changed, $this->size($saved)));

        return self::SUCCESS;
    }

    private function size(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1).' MB'
            : number_format($bytes / 1024, 0).' KB';
    }
}
