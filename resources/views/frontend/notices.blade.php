@extends('layouts.frontend')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold mb-4">Notice Board</h1>
    <ul class="list-disc ml-6">
        @foreach($notices as $notice)
            <li>{{ $notice->title }} - {{ $notice->created_at->format('d M Y') }}</li>
        @endforeach
    </ul>
</div>
@endsection
@extends('layouts.frontend')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6 text-center">Notice Board</h1>
    @foreach($notices as $notice)
        <div class="p-4 border rounded mb-2">
            <h3 class="font-bold">{{ $notice->title }}
            <p>{{ $notice->created_at->format('d M Y') }}</p>
            <p>{{ $notice->description }}</p>
        </div>
    @endforeach
</div>
@endsection
