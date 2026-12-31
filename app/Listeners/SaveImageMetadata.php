<?php

namespace App\Listeners;

use App\Models\MediaMetadata;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use UniSharp\LaravelFilemanager\Events\ImageWasUploaded;

class SaveImageMetadata
{
    public function handle(ImageWasUploaded $event): void
    {
        $absolutePath = $event->path();

        $disk = Storage::disk(config('lfm.disk', 'public'));

        $diskRoot = rtrim($disk->path(''), DIRECTORY_SEPARATOR);

        $relativePath = ltrim(
            substr($absolutePath, strlen($diskRoot)),
            DIRECTORY_SEPARATOR
        );

        $relativePath = str_replace('\\', '/', $relativePath);

        MediaMetadata::updateOrCreate(
            ['file_path' => $relativePath],
            [
                'caption' => request()->input('caption'),
                'alt_text' => request()->input('alt_text'),
            ]
        );
    }
}
