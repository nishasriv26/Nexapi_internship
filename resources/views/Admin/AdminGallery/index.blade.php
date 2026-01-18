@extends('Admin.layouts.master')

@section('main-body')
<div class="content-body">
    <div class="container-fluid">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('Gallery.create') }}" class="btn btn-main" style="...">Create Gallery</a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            @forelse ($galleries as $gallery)
                <div style="width: calc(33.33% - 13.33px); ...">
                @if ($gallery->image && $gallery->image !== 'noimage.jpg')
            <img src="{{ asset('public/storage/photo/' . $gallery->image) }}" alt="{{ $gallery->title }}" style="width: 80%; height: 200px; object-fit: cover;">
        @else
            <div style="width: 100%; height: 200px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                <span style="color: #888;">No Image</span>
            </div>
        @endif

                    <div style="...">
                        <h5>{{ $gallery->title }}</h5>
                        <a href="{{ route('Gallery.edit', $gallery->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('Gallery.destroy', $gallery->id) }}" method="POST" style="...">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>No gallery items found.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
