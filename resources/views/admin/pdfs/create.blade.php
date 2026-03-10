@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Upload PDF</h1>

    <form action="{{ route('pdfs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label>Title</label>
            <input name="title" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label>PDF File</label>
            <input type="file" name="file" class="w-full p-2 border rounded" required>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Upload</button>
    </form>

</div>
@endsection
