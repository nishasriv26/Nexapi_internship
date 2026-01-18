<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminGallery;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $galleries = AdminGallery::all();
        return view('Admin.AdminGallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('Admin.AdminGallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        $imageName = 'noimage.jpg';
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/gallery', $imageName);
        }

        AdminGallery::create([
            'title' => $request->title,
            'image' => $imageName,
        ]);

        return redirect()->route('Gallery.index')->with('success', 'Gallery item created successfully.');
    }

    public function edit($id)
    {
        $gallery = AdminGallery::findOrFail($id);
        return view('Admin.AdminGallery.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = AdminGallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if not default
            if ($gallery->image !== 'noimage.jpg') {
                Storage::delete('public/gallery/' . $gallery->image);
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->storeAs('public/gallery', $imageName);
            $gallery->image = $imageName;
        }

        $gallery->title = $request->title;
        $gallery->save();

        return redirect()->route('Gallery.index')->with('success', 'Gallery updated successfully.');
    }

    public function destroy($id)
    {
        $gallery = AdminGallery::findOrFail($id);

        if ($gallery->image !== 'noimage.jpg') {
            Storage::delete('public/gallery/' . $gallery->image);
        }

        $gallery->delete();

        return redirect()->route('Gallery.index')->with('success', 'Gallery deleted successfully.');
    }
}
