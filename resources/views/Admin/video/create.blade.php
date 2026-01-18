@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <h3>Create Video</h3>
        <form action="{{ route('video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Upload Video:</label>
                <input type="file" name="video" class="form-control" accept="video/*" required>
            </div>

            <button type="submit" class="btn btn-success mt-2">Submit</button>
        </form>
    </div>
</div>

@endsection
