<?php

namespace App\Http\Controllers;

use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;

abstract class Controller
{
    protected function storeCompressedImage(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        return app(ImageUploadService::class)->storeCompressed($file, $directory, $disk);
    }
}
