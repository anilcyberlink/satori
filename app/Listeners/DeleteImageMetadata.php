<?php

namespace App\Listeners;

use App\Models\MediaMetadata;
use App\Support\MediaPath;
use UniSharp\LaravelFilemanager\Events\ImageWasDeleted;

class DeleteImageMetadata
{
    public function handle(ImageWasDeleted $event): void
    {
        $relativePath = MediaPath::relative($event->path());

        if (!$relativePath) {
            return;
        }

        MediaMetadata::where('file_path', $relativePath)->delete();
    }
}