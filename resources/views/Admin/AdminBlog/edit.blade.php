@extends('Admin.layouts.master')

@section('main-body')
<div class="content-body">
    <div class="container-fluid">
        <div class="card mt-4">
            <div class="card-header">
                <h4>Edit Blog</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('Blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Title</label>
                        <input type="text" name="blogstitle" class="form-control" value="{{ $blog->blogstitle }}" required>
                    </div>

                    <div class="form-group mt-3">
                        <label>Content</label>
                        <textarea name="blogscontent" class="form-control" rows="5" required>{{ $blog->blogscontent }}</textarea>
                    </div>

                    <div class="form-group mt-3">
                        <label>Image</label><br>
                        @if ($blog->blogsimage && $blog->blogsimage !== 'noimage.jpg')
                            <img src="{{ asset('storage/blogs/' . $blog->blogsimage) }}" height="60" alt="Image"><br><br>
                        @endif
                        <input type="file" name="blogsimage" class="form-control" accept="image/*">
                        <small class="text-muted">Leave blank if you don't want to change the image.</small>
                    </div>

                    <button type="submit" class="btn btn-success mt-4">Update Blog</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
