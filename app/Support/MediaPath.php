<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaPath
{
    public static function relative(string $absolutePath): ?string
    {
        $disk = Storage::disk(config('lfm.disk', 'public'));

        $root = rtrim(
            str_replace('\\', '/', $disk->path('')),
            '/'
        ) . '/';

        $path = str_replace('\\', '/', $absolutePath);

        if (stripos($path, $root) !== 0) {
            return null;
        }

        return ltrim(substr($path, strlen($root)), '/');
    }
}