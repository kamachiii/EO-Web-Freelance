<?php

namespace Tests\Feature;

use App\Models\GalleryPhoto;
use App\Support\ImageOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizerTest extends TestCase
{
    use RefreshDatabase;

    /** Foto berisi derau supaya JPEG-nya besar dan kompres terasa. */
    private function noisyJpeg(int $width, int $height): string
    {
        $image = imagecreatetruecolor($width, $height);

        for ($i = 0; $i < 700; $i++) {
            imagefilledrectangle(
                $image,
                random_int(0, $width),
                random_int(0, $height),
                random_int(0, $width),
                random_int(0, $height),
                imagecolorallocate($image, random_int(0, 255), random_int(0, 255), random_int(0, 255)),
            );
        }

        ob_start();
        imagejpeg($image, null, 100);

        return (string) ob_get_clean();
    }

    public function test_large_photo_is_resized_and_converted_to_a_smaller_webp(): void
    {
        $original = $this->noisyJpeg(3000, 2000);

        $webp = ImageOptimizer::optimize($original);

        $this->assertNotNull($webp);
        $this->assertLessThan(strlen($original), strlen($webp));

        $size = getimagesizefromstring($webp);
        $this->assertSame(IMAGETYPE_WEBP, $size[2]);
        $this->assertSame(ImageOptimizer::MAX_EDGE, max($size[0], $size[1]));
        $this->assertEqualsWithDelta(1.5, $size[0] / $size[1], 0.01);
    }

    public function test_unreadable_data_is_left_alone(): void
    {
        $this->assertNull(ImageOptimizer::optimize('bukan gambar'));
    }

    public function test_command_compresses_existing_uploads_and_removes_the_old_file(): void
    {
        Storage::fake('media');
        Storage::disk('media')->put('lama.jpg', $this->noisyJpeg(2400, 1600));
        $photo = GalleryPhoto::create(['image' => 'lama.jpg']);

        $this->artisan('images:optimize', ['--dry-run' => true])->assertSuccessful();
        $this->assertSame('lama.jpg', $photo->fresh()->image);

        $this->artisan('images:optimize')->assertSuccessful();

        $photo->refresh();
        $this->assertStringEndsWith('.webp', $photo->image);
        Storage::disk('media')->assertExists($photo->image);
        Storage::disk('media')->assertMissing('lama.jpg');
    }
}
