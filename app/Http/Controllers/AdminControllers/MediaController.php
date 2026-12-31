<?php

namespace App\Http\Controllers\AdminControllers;

use App\Models\MediaMetadata;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class MediaController extends Controller
{
    public function metadata(Request $request)
    {
        $filePath = $request->query('file_path');

        if (!$filePath) {
            return response()->json([
                'success' => false,
                'message' => 'File path is required.',
            ], 422);
        }

        $metadata = MediaMetadata::where('file_path', $filePath)->first();

        return response()->json([
            'success' => true,
            'alt_text' => $metadata?->alt_text ?? '',
            'caption' => $metadata?->caption ?? '',
        ]);
    }
}
