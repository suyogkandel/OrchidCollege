@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Edit Notice</h1>

    <form action="{{ route('notices.update', $notice->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input name="title" value="{{ $notice->title }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" class="w-full p-2 border rounded" rows="5" required>
                {{ $notice->description }}
            </textarea>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
    </form>

</div>
@endsection
