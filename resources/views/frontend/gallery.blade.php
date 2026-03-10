@extends('layouts.frontend')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6 text-center">Gallery</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($images as $image)
            <div class="border rounded shadow hover:shadow-lg transition duration-200">
                <img src="{{ asset('storage/gallery/'.$image->image_path) }}" alt="{{ $image->title }}" class="w-full h-48 object-cover rounded-t">
                <div class="p-4">
                    <h2 class="text-lg font-semibold">{{ $image->title }}</h2>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
