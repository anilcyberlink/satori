<?php

namespace App\Http\Controllers\AdminControllers\Inquiry;

use App\Http\Controllers\Controller;
use App\Models\Inquiry\CustomizeModel;
use App\Models\Inquiry\SuggestionModel;

class TripCustomizeController extends Controller
{
    public function index()
    {
        $customize = CustomizeModel::latest('id')->get();
        // dd($customize);

        return view('admin.trip-customize.index', compact('customize'));
    }

    public function show($id)
    {
        $customize = CustomizeModel::findOrFail($id);

        return view('admin.trip-customize.show', compact('customize'));
    }

    public function showsuggestion()
    {
        $customize = SuggestionModel::latest('id')->get();

        return view('admin.trip-suggestion.index', compact('customize'));
    }

    public function destroy($id)
    {
        CustomizeModel::findOrFail($id)->delete();

        return redirect()->route('admin.trip.customize')
            ->with('success', 'Trip customization request deleted successfully.');
    }

    public function destroySuggestion($id)
    {
        SuggestionModel::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Suggestion deleted successfully.');
    }
}
