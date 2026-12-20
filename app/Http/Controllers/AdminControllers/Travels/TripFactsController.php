<?php

namespace App\Http\Controllers\AdminControllers\Travels;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Models\Travels\TripFactModel;
use Image;
use Illuminate\Support\Str;

class TripFactsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = TripFactModel::orderBy('id', 'desc')->get();
        return view('admin.trip-facts.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.trip-facts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'caption' => 'nullable',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10000',
        ]);

        $req = $request->only(['title', 'caption']);
        $req['status'] = $request->has('status') ? 1 : 0;
        $req['class'] = $request->input('class', null); // Store the icon class if provided

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $banner = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $banner_name = Str::slug($banner) . '-' . Str::random(5) . '.webp';
            $destinationPath = public_path('uploads/icons');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $banner_picture = Image::make($file->getRealPath());
            $banner_picture->encode('webp', 85)->save($destinationPath . '/' . $banner_name);

            $req['icon'] = $banner_name;
        }

        TripFactModel::create($req);

        return redirect()->back()->with('success', 'Successfully added.');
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
        $tripFact = TripFactModel::findOrFail($id);
        return view('admin.trip-facts.edit', compact('tripFact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tripFact = TripFactModel::findOrFail($id);
        $request->validate([
            'title' => 'required',
            'caption' => 'nullable',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10000',
        ]);
        $req = $request->only(['title', 'caption']);
        $req['status'] = $request->has('status') ? 1 : 0;
        $req['class'] = $request->input('class', null); // Store the icon class if provided 
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $banner = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $banner_name = Str::slug($banner) . '-' . Str::random(5) . '.webp';
            $destinationPath = public_path('uploads/icons');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $banner_picture = Image::make($file->getRealPath());
            $banner_picture->encode('webp', 85)->save($destinationPath . '/' . $banner_name);
            $req['icon'] = $banner_name;
            // Delete old icon after successfully saving the new one
            if ($tripFact->icon && file_exists($destinationPath . '/' . $tripFact->icon)) {
                unlink($destinationPath . '/' . $tripFact->icon);
            }
        }
        $tripFact->update($req);
        return redirect()->back()->with('success', 'Successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $tripFact = TripFactModel::findOrFail($id);

    // Delete icon file
    $destinationPath = public_path('uploads/icons');

    if ($tripFact->icon && file_exists($destinationPath . '/' . $tripFact->icon)) {
        unlink($destinationPath . '/' . $tripFact->icon);
    }

    $tripFact->delete();

    return response()->json(['success' => true, 'message' => 'Successfully deleted.']);
}
}
