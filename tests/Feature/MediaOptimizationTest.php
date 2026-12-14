<?php

namespace Tests\Feature;

use App\Filament\Resources\GalleryResource\Pages\CreateGallery;
use App\Models\Gallery;
use App\Models\User;
use App\Support\MediaOptimizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MediaOptimizationTest extends TestCase
{
    use RefreshDatabase;

    /** A noisy photo-like JPEG (flat test images compress to nothing and prove little). */
    private function photo(int $w, int $h): string
    {
        $img = imagecreatetruecolor($w, $h);
        for ($y = 0; $y < $h; $y += 4) {
            for ($x = 0; $x < $w; $x += 4) {
                imagefilledrectangle($img, $x, $y, $x + 3, $y + 3, imagecolorallocate($img, ($x * 7 + $y) % 256, ($y * 3) % 256, mt_rand(0, 255)));
            }
        }
        $path = tempnam(sys_get_temp_dir(), 'img') . '.jpg';
        imagejpeg($img, $path, 95);
        imagedestroy($img);

        return $path;
    }

    public function test_large_photo_is_resized_and_converted_to_webp(): void
    {
        $source = $this->photo(3000, 2000);

        [$bytes, $extension] = MediaOptimizer::optimiseImageFile($source, 1600, 1600);

        $this->assertSame('webp', $extension);
        $info = getimagesizefromstring($bytes);
        $this->assertSame([1600, 1067], [$info[0], $info[1]]);
        $this->assertLessThan(filesize($source) / 3, strlen($bytes));
    }

    public function test_small_image_is_not_enlarged_and_transparency_is_kept(): void
    {
        $img = imagecreatetruecolor(300, 200);
        imagesavealpha($img, true);
        imagefill($img, 0, 0, imagecolorallocatealpha($img, 0, 0, 0, 127));
        imagefilledellipse($img, 150, 100, 120, 120, imagecolorallocate($img, 16, 168, 152));
        $path = tempnam(sys_get_temp_dir(), 'png') . '.png';
        imagepng($img, $path);

        [$bytes] = MediaOptimizer::optimiseImageFile($path, 1600, 1600);
        $out = imagecreatefromstring($bytes);

        $this->assertSame([300, 200], [imagesx($out), imagesy($out)]);
        $alpha = (imagecolorat($out, 2, 2) >> 24) & 0x7F;
        $this->assertGreaterThan(100, $alpha, 'corner should stay transparent');
    }

    public function test_admin_upload_is_stored_optimised(): void
    {
        Storage::fake('public');
        config(['app.admin_emails' => []]);
        $this->actingAs(User::factory()->create());

        $upload = UploadedFile::fake()->createWithContent('phone-photo.jpg', file_get_contents($this->photo(2400, 1800)));

        Livewire::test(CreateGallery::class)
            ->fillForm(['image' => $upload, 'title' => 'Office visit'])
            ->call('create')
            ->assertHasNoFormErrors();

        $path = Gallery::firstOrFail()->image;
        $this->assertStringStartsWith('gallery/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);
        $info = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame(1600, $info[0]);
    }

    public function test_command_optimises_existing_uploads(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gallery/old.jpg', file_get_contents($this->photo(2600, 1700)));
        $gallery = Gallery::create(['title' => 'Old', 'image' => 'gallery/old.jpg']);

        $this->artisan('media:optimize --dry-run')->assertSuccessful();
        $this->assertSame('gallery/old.jpg', $gallery->fresh()->image);

        $this->artisan('media:optimize')->assertSuccessful();
        $new = $gallery->fresh()->image;
        $this->assertStringEndsWith('.webp', $new);
        Storage::disk('public')->assertExists($new);
        Storage::disk('public')->assertMissing('gallery/old.jpg');
    }

    /** A one-page PDF (A4) holding a high-resolution JPEG, like a scanned circular. */
    private function scannedPdf(): string
    {
        $jpeg = file_get_contents($this->photo(2480, 3508));
        [$w, $h] = [2480, 3508];
        $content = "q 595 0 0 842 0 0 cm /Im0 Do Q";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>',
            "<< /Type /XObject /Subtype /Image /Width $w /Height $h /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length " . strlen($jpeg) . " >>\nstream\n$jpeg\nendstream",
            '<< /Length ' . strlen($content) . " >>\nstream\n$content\nendstream",
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $i => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n$body\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF\n";

        $path = tempnam(sys_get_temp_dir(), 'pdf') . '.pdf';
        file_put_contents($path, $pdf);

        return $path;
    }

    public function test_scanned_pdf_is_compressed_when_ghostscript_is_available(): void
    {
        if (MediaOptimizer::ghostscript() === null) {
            $this->markTestSkipped('Ghostscript (gs) is not installed.');
        }

        $source = $this->scannedPdf();
        $compressed = MediaOptimizer::compressPdfFile($source);

        $this->assertNotNull($compressed);
        $this->assertStringStartsWith('%PDF', $compressed);
        $this->assertLessThan(filesize($source) * 0.5, strlen($compressed));
    }

    public function test_pdf_upload_limit_follows_the_server(): void
    {
        $limit = MediaOptimizer::uploadLimitKb();
        $this->assertGreaterThan(0, $limit);
        $this->assertLessThanOrEqual(10240, $limit);
    }
}
