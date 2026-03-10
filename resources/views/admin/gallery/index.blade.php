@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Gallery Images</h1>

    <a href="{{ route('gallery.create') }}" 
       class="px-4 py-2 bg-blue-600 text-white rounded">
        + Upload Image
    </a>

    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($images as $img)
            <div class="border rounded p-2 bg-white dark:bg-gray-800">
                <img src="{{ asset('storage/' . $img->image_path) }}" 
                     class="w-full h-32 object-cover rounded">

                <h2 class="text-center mt-2 font-semibold">{{ $img->title }}</h2>

                <div class="flex justify-center mt-3 gap-2">
                    <a href="{{ route('gallery.edit', $img->id) }}"
                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </a>

                    <form action="{{ route('gallery.delete', $img->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
