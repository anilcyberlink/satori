<?php

namespace App\Http\Controllers\AdminControllers\Images;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Images\ImageModel;
use App\Models\Images\ImageCategoryModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;
use App\Services\SeoService;

class ImageController extends Controller
{
    protected $seoService;
    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ImageModel::with('category')->orderBy('ordering', 'asc')->orderBy('id', 'desc')->get();

        return view('admin.images.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ImageCategoryModel::orderBy('ordering', 'asc')->get();
        $ordering = (ImageModel::max('ordering') ?? 0) + 1;

        return view('admin.images.create', compact('ordering', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['uri' => Str::slug($request->uri ?: $request->title)]);
        $request->validate([
            'title' => 'required',
            'uri' => 'required|unique:cl_images,uri',
            'category_id' => 'required|exists:cl_image_categories,id',
            'brief' => 'nullable|string',
            'video_link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->all();
        $file = $request->file('image');
        $image_name = '';

        if ($request->hasFile('image')) {
            $product = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $image_name = Str::slug($product) . '-' . Str::random(5) . '.webp';
            $destinationPath = public_path('uploads/images');

            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            Image::make($file->getRealPath())->encode('webp', 85)->save($destinationPath . '/' . $image_name);
        }

        $data['image'] = $image_name;
        $data['uri'] = Str::slug($request->uri);
        $data['status'] = 1;

        $result = ImageModel::create($data);

        if ($result) {
            // SEO
            // $this->seoService->save($result, $request);

            return redirect()->back()->with('success', 'Stored Successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = ImageModel::findOrFail($id);
        $categories = ImageCategoryModel::orderBy('ordering', 'asc')->get();

        return view('admin.images.edit', compact('data', 'categories'));
    }

    public function removeImage($id)
    {
        $data = ImageModel::findOrFail($id);
        if ($data->image) {
            $imagePath = public_path('uploads/images/' . $data->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
            $data->image = null;
            $data->save();
        }
        return response()->json(['success' => true, 'message' => 'Image removed successfully.']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $image = ImageModel::findOrFail($id);
        $request->merge(['uri' => Str::slug($request->uri ?: $request->title)]);
        $request->validate([
            'title' => 'required',
            'uri' => 'required|unique:cl_images,uri,' . $id . ',id',
            'category_id' => 'required|exists:cl_image_categories,id',
            'brief' => 'nullable|string',
            'video_link' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => 'required|in:0,1',
        ]);
        $data = $request->all();
        $oldImage = $image->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $product = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $image_name = Str::slug($product) . '-' . Str::random(5) . '.webp';
            $destinationPath = public_path('uploads/images');
            if (!File::isDirectory($destinationPath)) File::makeDirectory($destinationPath, 0755, true);
            Image::make($file->getRealPath())->encode('webp', 85)->save($destinationPath . '/' . $image_name);
            $data['image'] = $image_name;
        } else {
            unset($data['image']);
        }
        $data['uri'] = Str::slug($request->uri);
        $result = $image->update($data);
        if ($result) {
            if ($request->hasFile('image') && $oldImage) {
                $oldImagePath = public_path('uploads/images/' . $oldImage);
                if (File::exists($oldImagePath)) File::delete($oldImagePath);
            }
            // $this->seoService->save($image, $request);

            return redirect()->back()->with('success', 'Updated Successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = ImageModel::findOrFail($id);
        if ($data->image) {
            $imagePath = public_path('uploads/images/' . $data->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        $result = $data->delete();
        if ($result) {
            return redirect()->back()->with('success', 'Deleted Successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
