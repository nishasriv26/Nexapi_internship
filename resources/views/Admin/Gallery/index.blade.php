@extends('Admin.layouts.master')

@section('main-body')

<div class="content-body">
    <div class="container-fluid">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('Gallery.create') }}" class="btn btn-main" style="height: 40px; border: 1px solid #333; padding: 8px 16px; background-color:rgb(8, 8, 118); color: white; text-decoration: none; border-radius: 5px;">Create Gallery</a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            @forelse ($galleries as $gallery)
    <div style="width: calc(33.33% - 13.33px); background: #fff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
        @if ($gallery->image && $gallery->image !== 'noimage.jpg')
            <img src="{{ asset('public/storage/gallery/' . $gallery->image) }}" alt="{{ $gallery->title }}" style="width: 80%; height: 200px; object-fit: cover;">
        @else
            <div style="width: 100%; height: 200px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                <span style="color: #888;">No Image</span>
            </div>
        @endif
        <div style="padding: 12px; text-align: center;">
            <h5 style="margin: 0 0 10px 0; font-size: 16px; color: #333;">{{ $gallery->title }}</h5>

            <a href="{{ route('Gallery.edit', $gallery->id) }}" style="display: inline-block; margin: 4px; padding: 6px 12px; background-color: #ffc107; color: #000; border-radius: 4px; text-decoration: none;">Edit</a>

            <form action="{{ route('Gallery.destroy', $gallery->id) }}" method="POST" style="display: inline-block; margin: 4px;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure you want to delete this?')" style="padding: 6px 12px; background-color: #dc3545; color: #fff; border: none; border-radius: 4px;">Delete</button>
            </form>
        </div>
    </div>
@empty

                <div style="width: 100%; text-align: center; margin-top: 20px;">
                    <p style="color: #666;">No gallery items found.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
