<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebpImageUploadTest extends TestCase
{
    public function test_uploaded_images_are_stored_as_webp(): void
    {
        Storage::fake('public');

        $uploader = new class
        {
            use StoresImages;

            public function store(UploadedFile $image, string $directory): string
            {
                return $this->storeImage($image, $directory);
            }
        };

        $filename = $uploader->store(
            UploadedFile::fake()->image('example.png', 120, 80),
            'testing',
        );

        $path = 'testing/'.$filename;
        Storage::disk('public')->assertExists($path);

        $contents = Storage::disk('public')->get($path);

        $this->assertStringEndsWith('.webp', $filename);
        $this->assertSame('RIFF', substr($contents, 0, 4));
        $this->assertSame('WEBP', substr($contents, 8, 4));
    }
}
