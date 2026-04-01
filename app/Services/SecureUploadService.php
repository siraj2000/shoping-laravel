<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SecureUploadService
{
    public function storePublicImage(UploadedFile $file, string $directory): string
    {
        $allowedExtensions = config('uploads.images.allowed_extensions', []);
        $allowedMimeTypes = config('uploads.images.allowed_mime_types', []);

        $extension = Str::lower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();

        if (! in_array($extension, $allowedExtensions, true) || ! in_array($mimeType, $allowedMimeTypes, true)) {
            throw ValidationException::withMessages([
                'image_file' => 'The uploaded file type is not allowed.',
            ]);
        }

        $filename = Str::uuid()->toString().'.'.$extension;

        return Storage::disk('public')->putFileAs(trim($directory, '/'), $file, $filename);
    }
}
