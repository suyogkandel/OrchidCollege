@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-8">

    <h1 class="text-3xl font-bold">Admin Dashboard</h1>

    <!-- Notices -->
    <section>
        <h2 class="text-xl font-semibold mb-2">Notices</h2>
        @forelse($notices as $notice)
            <div class="p-4 border rounded-lg mb-2 bg-white dark:bg-gray-800">
                <h3 class="font-bold">{{ $notice->title }}</h3>
                <p>{{ $notice->description }}</p>
            </div>
        @empty
            <p>No notices available.</p>
        @endforelse
    </section>

    <!-- PDFs -->
    <section>
        <h2 class="text-xl font-semibold mb-2">PDF Downloads</h2>
        @forelse($pdfs as $pdf)
            <div class="p-4 border rounded-lg mb-2 bg-white dark:bg-gray-800">
                <h3 class="font-bold">{{ $pdf->title }}</h3>
                <a href="{{ asset('storage/' . $pdf->file_path) }}" class="text-blue-600" target="_blank">Download</a>
            </div>
        @empty
            <p>No PDFs uploaded.</p>
        @endforelse
    </section>

    <!-- Gallery -->
    <section>
        <h2 class="text-xl font-semibold mb-2">Gallery</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($gallery as $img)
            <div class="border rounded">
                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-32 object-cover">
                <p class="p-2">{{ $img->title }}</p>
            </div>
        @empty
            <p>No images uploaded.</p>
        @endforelse
        </div>
    </section>

    <!-- Admissions -->
    <section>
        <h2 class="text-xl font-semibold mb-2">Online Admissions</h2>
        @forelse($admissions as $admission)
            <div class="p-4 border rounded-lg mb-2 bg-white dark:bg-gray-800">
                <h3 class="font-bold">{{ $admission->name }}</h3>
                <p>Email: {{ $admission->email }}</p>
                <p>Phone: {{ $admission->phone }}</p>
            </div>
        @empty
            <p>No admissions yet.</p>
        @endforelse
    </section>

</div>
@endsection

