@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Manage PDFs</h1>

    <a href="{{ route('pdfs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
        + Upload PDF
    </a>

    <div class="mt-6">
        @foreach($pdfs as $pdf)
            <div class="p-4 border rounded mb-4 bg-white dark:bg-gray-800">
                <h2 class="font-bold text-xl">{{ $pdf->title }}</h2>

                <a href="{{ asset('storage/' . $pdf->file_path) }}" 
                   target="_blank" 
                   class="text-blue-600 underline">
                    Download PDF
                </a>

                <div class="mt-4 flex gap-2">
                    <a href="{{ route('pdfs.edit', $pdf->id) }}"
                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </a>

                    <form action="{{ route('pdfs.delete', $pdf->id) }}" method="POST">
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
