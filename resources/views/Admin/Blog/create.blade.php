@extends('Admin.layouts.master')

@section('main-body')

<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">
        <div class="card mt-4"  style="background-color:rgb(8, 8, 118); color: white;">
            <div class="card-header">
                <h4 class="card-title"   style="background-color:rgb(8, 8, 118); color: white;">Create Blog</h4>
            </div>
            <div class="card-body">
                
                <form action="{{ route('Blog.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" name="blogstitle" class="form-control" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="content">Content:</label>
                        <textarea name="blogscontent" class="form-control" rows="5" required></textarea>
                    </div>

                    <div class="form-group mt-3">
                        <label for="photo">Image:</label>
                        <input type="file" name="blogsimage" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-success mt-4" onclick="this.disabled=true; this.form.submit();">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>
<!--**********************************
    Content body end
***********************************-->

@endsection
