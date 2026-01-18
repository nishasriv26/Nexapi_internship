@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <h3>Edit Video</h3>
        <form action="{{ route('video.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
            </div>

            <div class="form-group">
                <label>Change Video (optional):</label>
                <input type="file" name="video" class="form-control" accept="video/*">
                <br>
                <strong>Current Video:</strong><br>
                <video width="200" controls>
                    <source src="{{ asset('uploads/videos/'.$video->video) }}" type="video/mp4">
                </video>
            </div>

            <button type="submit" class="btn btn-success mt-2">Update</button>
        </form>
    </div>
</div>

@endsection
