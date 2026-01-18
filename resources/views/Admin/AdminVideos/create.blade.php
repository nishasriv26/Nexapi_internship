@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <h3>Create Video</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mt-3">
                <label>Title:</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="form-group mt-3">
                <label>Upload Video:</label>
                <input type="file" name="video" class="form-control" accept="video/*" required>
            </div>

            <button type="submit" class="btn btn-success mt-4">Submit</button>
        </form>
    </div>
</div>

@endsection
