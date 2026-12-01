<?php

namespace DonorNexa\Services;

use DonorNexa\Contracts\ImageProcessor;
use DonorNexa\Exceptions\AppException;

class GdImageProcessor implements ImageProcessor
{
    public const MAX_SIDE     = 512;
    public const JPEG_QUALITY = 80;
    public const PNG_LEVEL    = 7;

    private const MAX_PIXELS = 25000000;

    public function process(string $sourcePath, string $targetPath, string $mime): void
    {
        $info = @getimagesize($sourcePath);

        if ($info === false) {
            throw new AppException('The uploaded photo is not a valid image.');
        }

        [$width, $height] = $info;

        if ($width < 1 || $height < 1 || $width * $height > self::MAX_PIXELS) {
            throw new AppException('The photo dimensions are too large. Please upload a smaller image.');
        }

        if (!extension_loaded('gd')) {
            if (!copy($sourcePath, $targetPath)) {
                throw new AppException('The photo could not be saved.');
            }

            return;
        }

        $isPng  = $mime === 'image/png';
        $source = $isPng ? @imagecreatefrompng($sourcePath) : @imagecreatefromjpeg($sourcePath);

        if ($source === false) {
            throw new AppException('The photo could not be read. Please upload a different image.');
        }

        $scale  = min(1.0, self::MAX_SIDE / max($width, $height));
        $newW   = max(1, (int) round($width * $scale));
        $newH   = max(1, (int) round($height * $scale));
        $target = imagecreatetruecolor($newW, $newH);

        if ($isPng) {
            imagealphablending($target, false);
            imagesavealpha($target, true);
            imagefilledrectangle($target, 0, 0, $newW, $newH, imagecolorallocatealpha($target, 0, 0, 0, 127));
        } else {
            imagefilledrectangle($target, 0, 0, $newW, $newH, imagecolorallocate($target, 255, 255, 255));
        }

        imagecopyresampled($target, $source, 0, 0, 0, 0, $newW, $newH, $width, $height);

        $saved = $isPng
            ? imagepng($target, $targetPath, self::PNG_LEVEL)
            : imagejpeg($target, $targetPath, self::JPEG_QUALITY);

        if (!$saved) {
            throw new AppException('The photo could not be compressed. Please try another image.');
        }
    }
}