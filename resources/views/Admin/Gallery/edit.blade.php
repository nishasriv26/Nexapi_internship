@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <div class="card mt-4">
            <div class="card-header">
                <h4 class="card-title">Edit Gallery</h4>
            </div>
            <div class="card-body">
                   <form action="{{ route('Gallery.update', ['gallery' => $gallery->id]) }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="title">Title:</label>
                        <input type="text" name="title" class="form-control" value="{{ $gallery->title }}" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="image">Image:</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if ($gallery->image && $gallery->image !== 'noimage.jpg')
                            <img src="{{ asset('public/storage/gallery/' . $gallery->image) }}" alt="Current Image" style="margin-top: 10px; height: 200px;">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary mt-4">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
