<?php

namespace App\Http\Controllers\AdminControllers\Images;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Images\ImageCategoryModel;
use App\Services\SeoService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class ImagecategoryController extends Controller
{
    protected $seoService;
    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }
    
    public function index()
    {
        $data = ImageCategoryModel::withCount('images')->orderBy('id', 'desc')->get();
        
        return view('admin.image-category.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ordering = (ImageCategoryModel::max('ordering') ?? 0) + 1;

        return view('admin.image-category.create', compact('ordering'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'uri' => 'required|unique:cl_image_categories',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->all();
        $file = $request->file('banner');
        $product_name = '';

        if ($request->hasFile('banner')) {
            $product = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $product_name = Str::slug($product) . '-' . Str::random(5) . '.webp';

            $destinationPath = public_path('uploads/images');

            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $product_picture = Image::make($file->getRealPath());
            $product_picture->encode('webp', 85)->save($destinationPath . '/' . $product_name);
        }

        $data['banner'] = $product_name;
        $data['uri'] = Str::slug($request->uri);
        $data['status'] = 1;

        $result = ImageCategoryModel::create($data);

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
        $data = ImageCategoryModel::findOrFail($id);

        return view('admin.image-category.edit', compact('data'));
    }

    public function removeBanner($id)
    {
        $data = ImageCategoryModel::findOrFail($id);

        if ($data->banner) {
            $imagePath = public_path('uploads/images/' . $data->banner);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
            $data->banner = null;
            $data->save();
        }

        return response()->json(['success' => true, 'message' => 'Banner deleted successfully.']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $category = ImageCategoryModel::findOrFail($id);
        $request->merge(['uri' => Str::slug($request->uri)]);
        $request->validate([
            'title' => 'required',
            'uri' => 'required|unique:cl_image_categories,uri,' . $id . ',id',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => 'required|in:0,1',
        ]);

        $data = $request->all();
        $oldBanner = $category->banner;
        $file = $request->file('banner');

        if ($request->hasFile('banner')) {
            $product = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $product_name = Str::slug($product) . '-' . Str::random(5) . '.webp';
            $destinationPath = public_path('uploads/images');

            if (!File::isDirectory($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $product_picture = Image::make($file->getRealPath());
            $product_picture->encode('webp', 85)->save($destinationPath . '/' . $product_name);
            $data['banner'] = $product_name;
        } else {
            unset($data['banner']);
        }

        $data['uri'] = Str::slug($request->uri);
        $result = $category->update($data);

        if ($result) {
            if ($request->hasFile('banner') && $oldBanner) {
                $oldImagePath = public_path('uploads/images/' . $oldBanner);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            // SEO
            // $this->seoService->save($category, $request);

            return redirect()->back()->with('success', 'Updated Successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = ImageCategoryModel::findOrFail($id);
        if ($data->images()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete this category because it contains images.');
        }
        if ($data->banner) {
            $imagePath = public_path('uploads/images/' . $data->banner);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        $data->delete();
        return redirect()->back()->with('success', 'Deleted Successfully.');
    }
}
