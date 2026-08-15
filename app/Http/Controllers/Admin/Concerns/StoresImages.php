<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;

trait StoresImages
{
    private function storeImage(UploadedFile $image, string $directory): string
    {
        $filename = Str::uuid().'.webp';
        $manager = Image::getFacadeRoot();
        $decoded = method_exists($manager, 'decode')
            ? $manager->decode($image)
            : $manager->read($image);
        $encoded = $decoded->encode(new WebpEncoder(82));

        $stored = Storage::disk('public')->put(
            trim($directory, '/').'/'.$filename,
            (string) $encoded,
        );

        if (! $stored) {
            throw new RuntimeException('The converted WebP image could not be stored.');
        }

        return $filename;
    }

    private function deleteImage(?string $filename, string $directory): void
    {
        if ($filename) {
            Storage::disk('public')->delete($directory.'/'.$filename);
        }
    }
}
