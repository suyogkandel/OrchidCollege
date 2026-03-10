@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Edit PDF</h1>

    <form action="{{ route('pdfs.update', $pdf->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input name="title" value="{{ $pdf->title }}" class="w-full p-2 border rounded" required>
        </div>

        <div>
            <label>Replace PDF (optional)</label>
            <input type="file" name="file" class="w-full p-2 border rounded">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Update</button>
    </form>

</div>
@endsection
