@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Edit Gallery Image</h1>

    <img src="{{ asset('storage/' . $image->image_path) }}" 
         class="w-48 h-48 object-cover rounded mb-4">

    <form action="{{ route('gallery.update', $image->id) }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-4">

        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input name="title" value="{{ $image->title }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label>Replace Image (optional)</label>
            <input type="file" name="image" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
    </form>

</div>
@endsection
