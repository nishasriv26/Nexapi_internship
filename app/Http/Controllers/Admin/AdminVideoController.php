<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adminvideo;
use Illuminate\Support\Facades\File;

class AdminVideoController extends Controller
{
    public function index()
    {
        $videos = Adminvideo::all();
        return view('Admin.AdminVideos.index', compact('videos'));
    }

    public function create()
    {
        return view('Admin.AdminVideos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimes:mp4,avi,mov|max:204800',
        ]);

        $videoName = time() . '.' . $request->video->getClientOriginalExtension();
        $request->video->move(public_path('uploads/videos'), $videoName);

        Adminvideo::create([
            'title' => $request->title,
            'video' => $videoName,
        ]);

        return redirect()->route('video.index')->with('success', 'Video uploaded successfully.');
    }

    public function edit($id)
    {
        $video = Adminvideo::findOrFail($id);
        return view('Admin.AdminVideos.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Adminvideo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'nullable|file|mimes:mp4,avi,mov|max:204800',
        ]);

        if ($request->hasFile('video')) {
            $videoPath = public_path('uploads/videos/' . $video->video);
            if (File::exists($videoPath)) {
                File::delete($videoPath);
            }

            $newVideoName = time() . '.' . $request->video->getClientOriginalExtension();
            $request->video->move(public_path('uploads/videos'), $newVideoName);
            $video->video = $newVideoName;
        }

        $video->title = $request->title;
        $video->save();

        return redirect()->route('video.index')->with('success', 'Video updated successfully.');
    }

    public function destroy($id)
    {
        $video = Adminvideo::findOrFail($id);

        $videoPath = public_path('uploads/videos/' . $video->video);
        if (File::exists($videoPath)) {
            File::delete($videoPath);
        }

        $video->delete();

        return redirect()->route('video.index')->with('success', 'Video deleted successfully.');
    }
}
