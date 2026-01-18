<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $blogs = Blogs::all(); // Fetch all blogs
    return view('Admin.Blog.index', compact('blogs')); // Pass data to view
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('Admin.Blog.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $request->validate([
        'blogstitle' => 'required|string|max:255',
        'blogscontent' => 'required|string',
        'blogsimage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($request->hasFile('blogsimage')) {
        $filename = pathinfo($request->file('blogsimage')->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $request->file('blogsimage')->getClientOriginalExtension();
        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
        $request->file('blogsimage')->move(public_path('storage/Adminblogs'), $fileNameToStore);

    } else {
        $fileNameToStore = 'noimage.jpg';
    }

    Blogs::create([
        'blogstitle' => $request->input('blogstitle'),
        'blogscontent' => $request->input('blogscontent'),
        'blogsimage' => $fileNameToStore,
    ]);

    return redirect()->route('Blog.index')->with('success', 'Blog post successfully added');
}


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\vc  $vc
     * @return \Illuminate\Http\Response
     */
    public function show(vc $vc)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\vc  $vc
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
{
    $blog = Blogs::findOrFail($id);
    return view('Admin.Blog.edit', compact('blog'));
}


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\vc  $vc
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'blogstitle' => 'required|string|max:255',
        'blogscontent' => 'required|string',
        'blogsimage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $blog = Blogs::findOrFail($id);

    // Handle image upload if new image provided
    if ($request->hasFile('blogsimage')) {
        $filename = pathinfo($request->file('blogsimage')->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $request->file('blogsimage')->getClientOriginalExtension();
        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
        $request->file('blogsimage')->move(public_path('storage/blogs'), $fileNameToStore);
        $blog->blogsimage = $fileNameToStore;
    }

    $blog->blogstitle = $request->input('blogstitle');
    $blog->blogscontent = $request->input('blogscontent');
    $blog->save();

    return redirect()->route('Blog.index')->with('success', 'Blog updated successfully.');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\vc  $vc
     * @return \Illuminate\Http\Response
     */
   public function destroy($id)
{
    $blog = Blogs::findOrFail($id);

    // Delete image file if it's not the default image
    if ($blog->blogsimage && $blog->blogsimage !== 'noimage.jpg') {
        $imagePath = public_path('storage/blogs/' . $blog->blogsimage);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete blog record
    $blog->delete();

    return redirect()->route('Blog.index')->with('success', 'Blog deleted successfully.');
}

}
