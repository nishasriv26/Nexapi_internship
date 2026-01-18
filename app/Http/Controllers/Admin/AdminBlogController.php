<?php

// app/Http/Controllers/Admin/AdminblogController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adminblog;
use Illuminate\Support\Facades\File;

class AdminblogController extends Controller
{
    public function index()
    {
        $blogs = Adminblog::all();
        return view('Admin.adminblog.index', compact('blogs'));
    }

    public function create()
    {
        return view('Admin.adminblog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'blogstitle' => 'required|string|max:255',
            'blogscontent' => 'required|string',
            'blogsimage' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only('blogstitle', 'blogscontent');

        if ($request->hasFile('blogsimage')) {
            $file = $request->file('blogsimage');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('blogs'), $filename);
            $data['blogsimage'] = 'blogs/' . $filename;
        }

        Adminblog::create($data);

        return redirect()->route('adminblog.index')->with('success', 'Blog created successfully!');
    }

    public function edit($id)
    {
        $blog = Adminblog::findOrFail($id);
        return view('Admin.adminblog.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $blog = Adminblog::findOrFail($id);

        $request->validate([
            'blogstitle' => 'required|string|max:255',
            'blogscontent' => 'required|string',
            'blogsimage' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $blog->blogstitle = $request->blogstitle;
        $blog->blogscontent = $request->blogscontent;

        if ($request->hasFile('blogsimage')) {
            // Delete old image
            if (File::exists(public_path($blog->blogsimage))) {
                File::delete(public_path($blog->blogsimage));
            }

            $file = $request->file('blogsimage');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('blogs'), $filename);
            $blog->blogsimage = 'blogs/' . $filename;
        }

        $blog->save();

        return redirect()->route('adminblog.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy($id)
    {
        $blog = Adminblog::findOrFail($id);

        // Delete image from folder
        if (File::exists(public_path($blog->blogsimage))) {
            File::delete(public_path($blog->blogsimage));
        }

        $blog->delete();

        return redirect()->route('adminblog.index')->with('success', 'Blog deleted successfully!');
    }
}
