<?php

namespace App\Http\Controllers\AdminControllers\Blogs;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Blogs\BlogModel;
use App\Models\Blogs\BlogTypeModel;
use App\Services\SeoService;

class BlogController extends Controller
{
    protected $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    public function index()
    {
        $data = BlogModel::with('blogType')->orderBy('blog_order', 'desc')->get();
        // dd($data);

        return view('admin.blogs.index', compact('data'));
    }

    public function create()
    {
        $ordering = BlogModel::max('blog_order') + 1;
        $type = BlogTypeModel::all();


        return view('admin.blogs.create', compact('ordering', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'uri' => 'required|string|max:191|unique:cl_blogs,uri',
            'sub_title' => 'nullable|string|max:255',
            'associated_title' => 'nullable|string|max:255',
            'brief' => 'nullable|string',
            'description' => 'nullable|string',
            'blog_writer' => 'nullable|string|max:191',
            'blog_type' => 'nullable',
            'blog_date' => 'nullable|date',
            'status' => 'required|in:0,1',
            'blog_order' => 'nullable|integer|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $result = BlogModel::create($validated);

        // Image Upload
        if ($request->hasFile('banner')) {
            $result->banner = $this->uploadImage($request->file('banner'));
        }
        if ($request->hasFile('thumbnail')) {
            $result->thumbnail = $this->uploadImage($request->file('thumbnail'));
        }

        $result->save();

        // SEO
        $this->seoService->save($result, $request);

        return redirect()->back()->with('success', 'Blog created successfully.');
    }

    public function edit($id)
    {
        $data = BlogModel::findOrFail($id);
        $type = BlogTypeModel::all();

        return view('admin.blogs.edit', compact('data', 'type'));
    }

    public function update(Request $request, $id)
    {
        $result = BlogModel::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'uri' => [
                'required',
                'string',
                Rule::unique('cl_blogs', 'uri')->ignore($result->id),
            ],
            'sub_title' => 'nullable|string|max:255',
            'associated_title' => 'nullable|string|max:255',
            'brief' => 'nullable|string',
            'description' => 'nullable|string',
            'blog_writer' => 'nullable|string|max:191',
            'blog_type' => 'nullable',
            'status' => 'required|in:0,1',
            'blog_order' => 'nullable|integer|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        // dd($request->all(), $validated);

        $result->update($validated);

        // Update Banner
        if ($request->hasFile('banner')) {
            $oldBanner = $result->banner;
            $result->banner = $this->uploadImage($request->file('banner'));
            $this->deleteImage($oldBanner);
        }

        // Update Thumbnail
        if ($request->hasFile('thumbnail')) {
            $oldThumbnail = $result->thumbnail;
            $result->thumbnail = $this->uploadImage($request->file('thumbnail'));
            $this->deleteImage($oldThumbnail);
        }

        $result->save();

        // SEO
        $this->seoService->save($result, $request);

        return redirect()->back()->with('success', 'Blog updated successfully.');
    }

    public function featured($id)
    {
        $data = BlogModel::findOrFail($id);

        if ($data->is_featured == 1) {
            $data->update([
                'is_featured' => 0
            ]);

            return redirect()->back()->with('success', 'Featured status removed successfully.');
        }

        BlogModel::where('is_featured', 1)->update([
            'is_featured' => 0
        ]);

        $data->update([
            'is_featured' => 1
        ]);

        return redirect()->back()->with('success', 'Blog featured successfully.');
    }

    public function inHome($id)
    {
        $data = BlogModel::findOrFail($id);

        if ($data->show_in_home == 1) {
            $data->update([
                'show_in_home' => 0,
                'home_selected_at' => null
            ]);

            return redirect()->back()->with('success', 'Status Changed successfully.');
        }

        $selectedBlogs = BlogModel::where('show_in_home', 1)
            ->orderBy('home_selected_at', 'asc')
            ->get();

        if ($selectedBlogs->count() >= 2) {
            $selectedBlogs->first()->update([
                'show_in_home' => 0,
                'home_selected_at' => null
            ]);
        }

        $data->update([
            'show_in_home' => 1,
            'home_selected_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status Changed successfully.');
    }

    public function destroy($id)
    {
        $result = BlogModel::findOrFail($id);

        $this->deleteImage($result->banner);
        $this->deleteImage($result->thumbnail);

        $result->delete();

        return redirect()->back()->with('success', 'Blog Deleted successfully.');
    }

    // Upload Image
    private function uploadImage($file)
    {
        $originalName = pathinfo(
            $file->getClientOriginalName(),
            PATHINFO_FILENAME
        );

        $extension = strtolower($file->getClientOriginalExtension());

        $imageName = Str::slug($originalName)
            . '-' . Str::random(5) . '.' . $extension;

        $destinationPath = public_path('uploads/blogs');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $imageName);

        return $imageName;
    }

    // Delete Image
    private function deleteImage($image)
    {
        if (!$image) {
            return;
        }

        $path = public_path('uploads/blogs/' . basename($image));

        if (file_exists($path)) {
            unlink($path);
        }
    }

    public function removeImage($id, $type)
    {
        if (!in_array($type, ['banner', 'thumbnail'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image type.'
            ], 422);
        }

        $blog = BlogModel::findOrFail($id);

        $image = $blog->$type;

        if (!$image) {
            return response()->json([
                'success' => false,
                'message' => 'Image not found.'
            ], 404);
        }

        $this->deleteImage($image);

        $blog->$type = null;
        $blog->save();

        return response()->json([
            'success' => true,
            'message' => ucfirst($type) . ' deleted successfully.'
        ]);
    }
}
