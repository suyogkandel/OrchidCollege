@extends('layouts.frontend')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6 text-center">Downloadable PDFs</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($pdfs as $pdf)
            <div class="border rounded shadow p-4 hover:shadow-lg transition duration-200 flex flex-col justify-between">
                <h2 class="text-lg font-semibold mb-4">{{ $pdf->title }}</h2>
                <a href="{{ asset('storage/pdfs/'.$pdf->file_path) }}" target="_blank" class="mt-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-center">
                    Download
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
