@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">

        <!-- Create Button -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('video.create') }}" class="btn" style="border-radius: 5px; background-color: navy; color: white;">
                + Create Video
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Video Table -->
        <div class="card mt-3">
            <div class="card-header" style="background-color:rgb(8, 8, 118); color: white;">
    <h4 class="mb-0">Video List</h4>
</div>

            <div class="card-body">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead style="background-color: navy; color: white;">
                        <tr>
                            <th style="width: 20%;">Title</th>
                            <th style="width: 50%;">Video</th>
                            <th style="width: 30%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($videos as $video)
                            <tr>
                                <td>{{ $video->title }}</td>
                                <td>
                                    <video width="200" controls>
                                        <source src="{{ asset('public/uploads/videos/' . $video->video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('video.edit', $video->id) }}" class="btn btn-sm" style="background-color: navy; color: white;">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('video.destroy', $video->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this video?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm" style="background-color: navy; color: white;">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No videos found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
