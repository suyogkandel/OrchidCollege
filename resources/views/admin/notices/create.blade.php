@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Add New Notice</h1>

    <form action="{{ route('notices.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label>Title</label>
            <input name="title" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" class="w-full p-2 border rounded" rows="5" required></textarea>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
    </form>

</div>
@endsection
