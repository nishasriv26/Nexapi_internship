<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::all();
        return view('Admin.video.index', compact('videos'));
    }

    public function create()
    {
        return view('Admin.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|mimes:mp4,mov,ogg,qt|max:20000',
        ]);

        // ✅ Create upload folder if it doesn't exist
        $destinationPath = public_path('uploads/videos');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $filename = time() . '.' . $request->video->extension();
        $request->video->move($destinationPath, $filename);

        Video::create([
            'title' => $request->title,
            'video' => $filename,
        ]);

        return redirect()->route('video.index')->with('success', 'Video uploaded successfully!');
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('Admin.video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);
        $video->title = $request->title;

        if ($request->hasFile('video')) {
            $oldPath = public_path('uploads/videos/' . $video->video);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $filename = time() . '.' . $request->video->extension();
            $request->video->move(public_path('uploads/videos'), $filename);
            $video->video = $filename;
        }

        $video->save();

        return redirect()->route('video.index')->with('success', 'Video updated successfully!');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        $filePath = public_path('uploads/videos/' . $video->video);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $video->delete();

        return redirect()->route('video.index')->with('success', 'Video deleted successfully!');
    }
}
