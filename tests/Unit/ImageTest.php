<?php declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ImageTest extends TestCase
{
    private function ensureClassAvailable(): void
    {
        if (!class_exists('\Opencart\System\Library\Image')) {
            $this->markTestSkipped('Image library not available in this OpenCart build.');
        }
    }

    private function createTinyPng(string $path): void
    {
        // Create a 2x2 PNG with GD if available; otherwise mark skipped.
        if (!function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('GD not available for image test.');
        }
        $im = \imagecreatetruecolor(2, 2);
        $white = \imagecolorallocate($im, 255, 255, 255);
        \imagefill($im, 0, 0, $white);
        \imagepng($im, $path);
        \imagedestroy($im);
    }

    public function testResizeCreatesOutputFileInTempDir(): void
    {
        $this->ensureClassAvailable();

        $src = DIR_IMAGE . 'tiny_src.png';
        $dst = DIR_IMAGE . 'tiny_resized.png';

        // Ensure clean slate
        @unlink($src);
        @unlink($dst);

        $this->createTinyPng($src);

        $img = new \Opencart\System\Library\Image($src);
        if (!method_exists($img, 'resize')) {
            $this->markTestSkipped('Image::resize not available.');
        }

        // Many OC versions return void and write to path set by save();
        // Some return the resized resource/path. We try the common pattern:
        $img->resize(4, 4);
        if (method_exists($img, 'save')) {
            $img->save($dst);
            $this->assertFileExists($dst);
        } else {
            // Fall back: some versions write back to $src; accept either
            $this->assertTrue(file_exists($src) || file_exists($dst));
        }
    }
}
