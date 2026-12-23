<?php

namespace App\Http\Controllers\AdminControllers\Blogs;

use App\Http\Controllers\Controller;
use App\Models\Blogs\BlogModel;
use Illuminate\Http\Request;
use App\Models\Blogs\BlogTypeModel;

class BlogTypeController extends Controller
{
    public function index()
    {
        $data = BlogTypeModel::withCount(['blogs'])->get();

        return view('admin.blog-types.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:cl_blog_types,title',
        ]);

        BlogTypeModel::create([
            'title' => $request->title,
        ]);

        return redirect()->back()->with('success', 'Blog type created successfully.');
    }

    public function update(Request $request, $id)
    {
        $data = BlogTypeModel::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255|unique:cl_blog_types,title,' . $id,
        ]);

        $data->update([
            'title' => $request->title,
        ]);

        return redirect()->back()->with('success', 'Blog type updated successfully.');
    }

    public function destroy($id)
    {
        $data = BlogTypeModel::findOrFail($id);

        $used = BlogModel::where('blog_type', $id)->exists();

        if ($used) {
            return redirect()->back()->with('error', 'Cannot delete this blog type because it is assigned to one or more blogs.');
        }

        $data->delete();

        return redirect()->back()->with('success', 'Blog type deleted successfully.');
    }
}
