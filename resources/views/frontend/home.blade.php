@extends('layouts.frontend')

@section('content')

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">Welcome to Orchid Secondary School</h1>

    <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Latest Notices</h2>
        <ul class="list-disc ml-6">
            @foreach($latestNotices as $notice)
                <li>{{ $notice->title }}</li>
            @endforeach
        </ul>
    </section>

    <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Gallery</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($galleryImages as $img)
                <img src="{{ asset('storage/'.$img->image_path) }}" class="w-full h-32 object-cover rounded">
            @endforeach
        </div>
    </section>

    <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Downloadable PDFs</h2>
        <ul class="list-disc ml-6">
            @foreach($pdfs as $pdf)
                <li>
                    <a href="{{ asset('storage/'.$pdf->file_path) }}" target="_blank" class="text-blue-600 underline">
                        {{ $pdf->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

</div>

@endsection
