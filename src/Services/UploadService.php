<?php

namespace DonorNexa\Services;

use DonorNexa\Contracts\ImageProcessor;
use DonorNexa\Exceptions\AppException;

class UploadService
{
    public static function photo(array $file, ?ImageProcessor $processor = null): string
    {
        self::checkUpload($file, 2 * 1024 * 1024, 'Photo');

        $mime = self::mimeOf($file['tmp_name']);
        $ext = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            default      => throw new AppException('Photo must be a JPG or PNG image.'),
        };

        [$relative, $absolute] = self::newTarget('photos', $ext);
        ($processor ?? new GdImageProcessor())->process($file['tmp_name'], $absolute, $mime);

        return $relative;
    }

    public static function licence(array $file): string
    {
        self::checkUpload($file, 5 * 1024 * 1024, 'Licence document');

        if (self::mimeOf($file['tmp_name']) !== 'application/pdf') {
            throw new AppException('Licence document must be a PDF file.');
        }

        return self::store($file, 'licences', 'pdf');
    }

    private static function checkUpload(array $file, int $maxBytes, string $label): void
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new AppException("$label upload failed. Please try again.");
        }
        if (($file['size'] ?? 0) > $maxBytes) {
            throw new AppException($label . ' is too large. Maximum size is ' . ($maxBytes / 1048576) . ' MB.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new AppException("$label upload is invalid.");
        }
    }

    private static function mimeOf(string $path): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        return (string) $finfo->file($path);
    }

    private static function store(array $file, string $folder, string $ext): string
    {
        [$relative, $absolute] = self::newTarget($folder, $ext);

        if (!move_uploaded_file($file['tmp_name'], $absolute)) {
            error_log('[upload] could not move file to ' . dirname($absolute), 3, BASE_PATH . '/logs/error.log');
            throw new AppException('The file could not be saved. Please try again.');
        }

        return $relative;
    }

    private static function newTarget(string $folder, string $ext): array
    {
        $dir = BASE_PATH . '/public/uploads/' . $folder;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = bin2hex(random_bytes(16)) . '.' . $ext;

        return ['uploads/' . $folder . '/' . $name, $dir . '/' . $name];
    }
}