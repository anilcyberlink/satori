<?php

namespace App\Http\Controllers\AdminControllers\Settings;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Settings\SettingModel;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use App\Services\SeoService;

class SettingController extends Controller
{
    protected $seoService;
    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }
    public function index()
    {
        $data = SettingModel::where('id', 1)->with('seo')->first();
        return view('admin.settings.setting', compact('data'));
    }

    public function store(Request $request)
    {
        return $request;
    }

    public function edit(Request $request)
    {
        $data = SettingModel::where('id', 1)->with('seo')->first();
        return view('admin.settings.setting');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'logo' => 'nullable|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);
        $data = SettingModel::findOrFail($id);

        
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            if ($data->logo && file_exists(public_path('uploads/original/' . $data->logo))) {
                unlink(public_path('uploads/original/' . $data->logo));
            }
            $destinationPath = public_path('uploads/original');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $logoName = time() . '_' . \Illuminate\Support\Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->move($destinationPath, $logoName);
            $data->logo = $logoName;
        }

        $data->site_name = $request->site_name;
        $data->phone = $request->phone;
        $data->mobile = $request->mobile;
        $data->whatsapp = $request->whatsapp;
        $data->email_primary = $request->email_primary;
        $data->email_secondary = $request->email_secondary;
        $data->address = $request->address;
        $data->reg_no = $request->reg_no;
        $data->po_box = $request->po_box;
        $data->license_no = $request->license_no;
        $data->google_map = $request->google_map;
        $data->facebook_link = $request->facebook_link;
        $data->twitter_link = $request->twitter_link;
        $data->linkedin_link = $request->linkedin_link;
        $data->youtube_link = $request->youtube_link;
        $data->instagram_link = $request->instagram_link;
        $data->tiktok_link = $request->tiktok_link;
        $data->establish = $request->establish;
        $data->support = $request->support;
        $data->experience = $request->experience;
        $data->referals = $request->referals;
        $data->overseas = $request->overseas;
        $data->copyright_text = $request->copyright_text;
        $data->footer_brief = $request->footer_brief;
        $data->office_hour = $request->office_hour;
        $data->invitation = $request->invitation;

        if ($data->save()) {
            $this->seoService->save($data, $request);
            return redirect()->back()->with('success', 'Update Sucessfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    // Delete Logo
    function destroy($id)
    {
        $data = SettingModel::find($id);
        if ($data->logo) {
            if (file_exists(env('PUBLIC_PATH') . 'uploads/medium/' . $data->logo)) {
                unlink(env('PUBLIC_PATH') . 'uploads/medium/' . $data->logo);
            }
            if (file_exists(env('PUBLIC_PATH') . 'uploads/original/' . $data->logo)) {
                unlink(env('PUBLIC_PATH') . 'uploads/original/' . $data->logo);
            }
        }
        $data->logo = NULL;
        $data->save();
        return response('Delete Successful.');
    }

}
