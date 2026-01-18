@extends('Admin.layouts.master')

@section('main-body')
<div class="content-body">
    <div class="container-fluid">

        <div class="mb-3">
           <a href="{{ route('Blog.create') }}" class="btn btn-primary">Create Blog</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mt-3">
            <div class="card-body">
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Title</th>
                            <th>Content</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($blogs as $blog)
                            <tr>
                                <td>{{ $blog->blogstitle }}</td>
                                <td style="max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $blog->blogscontent }}
                                </td>
                                <td>
                                    @if ($blog->blogsimage !== 'noimage.jpg')
                                        <img src="{{ asset('storage/blogs/' . $blog->blogsimage) }}" alt="Image" width="60">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('Blog.edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('Blog.destroy', $blog->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($blogs->isEmpty())
                    <p class="text-center mt-3">No blogs found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
