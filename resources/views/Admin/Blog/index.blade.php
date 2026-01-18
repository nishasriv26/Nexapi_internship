@extends('Admin.layouts.master')

@section('main-body')

<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">

        <!-- Create Button -->
        <div class="mb-3">
           <a href="{{ route('Blog.create') }}" class="btn btn-main" style="height: 40px; border: 2px solid #333; border-radius: 5px; background-color:rgb(8, 8, 118); color: white;">
              Create Blogs
           </a>
       </div>


        @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


        <!-- Blog Table Start -->
        <div class="card mt-3">
            <div class="card-body">
                <table class="table table-striped table-bordered"  style="background-color:rgb(8, 8, 118); color: white;">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Content</th>
                            <th scope="col">Photo</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody  >
                        @foreach ($blogs as $blog)
                            <tr >
                                <td>{{ $blog->blogstitle }}</td>
                                <td style="max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
    {{ $blog->blogscontent }}
</td>

                                <td>
                                    @if ($blog->blogsimage && $blog->blogsimage !== 'noimage.jpg')
                                        <img src="{{ asset('public/storage/blogs/' . $blog->blogsimage) }}" alt="Image" height="60"style=" width: 50px"; >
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
        <!-- Blog Table End -->

    </div>
</div>
<!--**********************************
    Content body end
***********************************-->

@endsection
