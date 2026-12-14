<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Shrinks admin uploads before they are stored.
 *
 * Images (JPEG/PNG/WebP): EXIF orientation applied, scaled down to fit the given box (never up),
 * metadata stripped (GPS, camera data), re-encoded as WebP at high quality. Transparency is kept.
 * If WebP is unavailable or the result is not smaller, the original format is kept instead.
 *
 * PDFs: compressed with Ghostscript when the server has it; the original is kept when it is not
 * available or the compressed file is not meaningfully smaller.
 *
 * Uses GD only (bundled with PHP on practically every host), so nothing extra to install.
 */
class MediaOptimizer
{
    public const WEBP_QUALITY = 82;

    public const JPEG_QUALITY = 84;

    /** Store an uploaded image optimised; returns the stored path relative to the disk. */
    public static function storeImage(UploadedFile $file, string $disk, ?string $directory, int $maxWidth, ?int $maxHeight = null): string
    {
        $directory = trim((string) $directory, '/');
        $optimised = static::optimiseImageFile($file->getRealPath(), $maxWidth, $maxHeight ?? $maxWidth);

        if ($optimised === null) {
            return $file->store($directory, $disk); // unsupported type (e.g. GIF) or GD failure: keep as uploaded
        }

        [$bytes, $extension] = $optimised;
        $path = ltrim($directory . '/' . Str::random(40) . '.' . $extension, '/');
        Storage::disk($disk)->put($path, $bytes, 'public');

        return $path;
    }

    /** Store an uploaded PDF, compressed when possible; returns the stored path relative to the disk. */
    public static function storePdf(UploadedFile $file, string $disk, ?string $directory): string
    {
        $directory = trim((string) $directory, '/');
        $compressed = static::compressPdfFile($file->getRealPath());

        if ($compressed === null) {
            return $file->store($directory, $disk);
        }

        $path = ltrim($directory . '/' . Str::random(40) . '.pdf', '/');
        Storage::disk($disk)->put($path, $compressed, 'public');

        return $path;
    }

    /**
     * Optimise an image file on disk.
     *
     * @return array{0: string, 1: string}|null [encoded bytes, extension], or null when the file can't be handled
     */
    public static function optimiseImageFile(string $sourcePath, int $maxWidth, int $maxHeight): ?array
    {
        try {
            $info = @getimagesize($sourcePath);
            $type = $info[2] ?? null;
            $image = match ($type) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
                IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
                IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
                default => false,
            };
            if (! $image) {
                return null;
            }

            if ($type === IMAGETYPE_JPEG) {
                $image = static::applyExifOrientation($image, $sourcePath);
            }

            $image = static::fitWithin($image, $maxWidth, $maxHeight);
            $hasAlpha = $type !== IMAGETYPE_JPEG;
            imagepalettetotruecolor($image);
            if ($hasAlpha) {
                imagealphablending($image, false);
                imagesavealpha($image, true);
            }

            $original = filesize($sourcePath) ?: PHP_INT_MAX;

            if (function_exists('imagewebp')) {
                $webp = static::capture(fn () => imagewebp($image, null, static::WEBP_QUALITY));
                if ($webp !== null && strlen($webp) < $original) {
                    imagedestroy($image);

                    return [$webp, 'webp'];
                }
            }

            // Fallback: same format as uploaded, re-encoded (still resized and metadata-free).
            $bytes = $type === IMAGETYPE_PNG
                ? static::capture(fn () => imagepng($image, null, 9))
                : static::capture(fn () => imagejpeg($image, null, static::JPEG_QUALITY));
            imagedestroy($image);

            if ($bytes === null) {
                return null;
            }

            return [$bytes, $type === IMAGETYPE_PNG ? 'png' : ($type === IMAGETYPE_WEBP ? 'webp' : 'jpg')];
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /** Compress a PDF with Ghostscript; returns the new bytes, or null to keep the original. */
    public static function compressPdfFile(string $sourcePath): ?string
    {
        $gs = static::ghostscript();
        if ($gs === null) {
            return null;
        }

        $out = tempnam(sys_get_temp_dir(), 'pdf');
        try {
            // /ebook = 150 dpi images: sharp on screen and fine for printing text documents.
            $command = sprintf(
                '%s -q -dNOPAUSE -dBATCH -dSAFER -sDEVICE=pdfwrite -dCompatibilityLevel=1.5 -dPDFSETTINGS=/ebook -dDetectDuplicateImages=true -sOutputFile=%s %s 2>&1',
                escapeshellarg($gs), escapeshellarg($out), escapeshellarg($sourcePath)
            );
            exec($command, $output, $status);

            $before = filesize($sourcePath) ?: 0;
            $after = is_file($out) ? (filesize($out) ?: 0) : 0;

            // Keep the compressed copy only if it worked and saves at least 10%.
            return ($status === 0 && $after > 0 && $after < $before * 0.9) ? file_get_contents($out) : null;
        } catch (Throwable $e) {
            report($e);

            return null;
        } finally {
            @unlink($out);
        }
    }

    /**
     * Largest upload (KB) the server will actually accept, capped at $capKb:
     * PHP's upload_max_filesize / post_max_size win over anything the form allows.
     */
    public static function uploadLimitKb(int $capKb = 10240): int
    {
        $toKb = function ($value): int {
            $value = trim((string) $value);
            if ($value === '' || $value === '0' || $value === '-1') {
                return PHP_INT_MAX;
            }
            $number = (float) $value;

            return (int) match (strtolower(substr($value, -1))) {
                'g' => $number * 1024 * 1024,
                'm' => $number * 1024,
                'k' => $number,
                default => $number / 1024,
            };
        };

        return max(1, min($capKb, $toKb(ini_get('upload_max_filesize')), $toKb(ini_get('post_max_size'))));
    }

    public static function ghostscript(): ?string
    {
        static $path = false;
        if ($path !== false) {
            return $path;
        }
        if (! function_exists('exec') || in_array('exec', array_map('trim', explode(',', (string) ini_get('disable_functions'))), true)) {
            return $path = null;
        }
        foreach (['gs', '/usr/bin/gs', '/usr/local/bin/gs', '/opt/homebrew/bin/gs'] as $candidate) {
            $found = trim((string) @exec('command -v ' . escapeshellarg($candidate) . ' 2>/dev/null'));
            if ($found !== '') {
                return $path = $found;
            }
        }

        return $path = null;
    }

    private static function fitWithin(\GdImage $image, int $maxWidth, int $maxHeight): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $maxWidth / $w, $maxHeight / $h);
        if ($scale >= 1) {
            return $image;
        }

        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        $resized = imagecreatetruecolor($nw, $nh);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($image);

        return $resized;
    }

    private static function applyExifOrientation(\GdImage $image, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }
        $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };
        if ($rotated) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private static function capture(callable $encode): ?string
    {
        ob_start();
        $ok = $encode();
        $bytes = ob_get_clean();

        return $ok && $bytes !== false && $bytes !== '' ? $bytes : null;
    }
}
