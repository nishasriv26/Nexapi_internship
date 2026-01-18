@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <div class="card mt-4"  style="background-color:rgb(8, 8, 118); color: white;">
            <div class="card-header">
                <h4 class="card-title"  style=" color: white;">Create Gallery</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('Gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="image">Image:</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-success mt-4" onclick="this.disabled=true; this.form.submit();">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
