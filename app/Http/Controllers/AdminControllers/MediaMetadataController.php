<?php

namespace App\Http\Controllers\AdminControllers;

use App\Http\Controllers\Controller;
use App\Models\MediaMetadata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaMetadataController extends Controller
{
  public function index(Request $request)
{
    $perPage = (int) $request->input('per_page', 20);

    // Allow only predefined page sizes
    if (!in_array($perPage, [20, 50, 100])) {
        $perPage = 20;
    }

    $query = MediaMetadata::query();

    // Search filename, caption and alt text
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('file_path', 'LIKE', "%{$search}%")
                ->orWhere('caption', 'LIKE', "%{$search}%")
                ->orWhere('alt_text', 'LIKE', "%{$search}%");
        });
    }

    // Filter images with missing captions
    if ($request->filter === 'missing_caption') {
        $query->where(function ($q) {
            $q->whereNull('caption')->orWhere('caption', '');
        });
    }

    // Filter images with missing alt text
    if ($request->filter === 'missing_alt') {
        $query->where(function ($q) {
            $q->whereNull('alt_text')->orWhere('alt_text', '');
        });
    }

    $media = $query->latest('id')
        ->paginate($perPage)
        ->withQueryString();

    return view('admin.media.index', compact('media', 'perPage'));
}

    public function update(Request $request, MediaMetadata $mediaMetadata)
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:2000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $mediaMetadata->update($validated);

        return back()->with('success', 'Image metadata updated successfully.');
    }
}
