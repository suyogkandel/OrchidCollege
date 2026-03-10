@extends('layouts.admin')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">Manage Notices</h1>

    <a href="{{ route('notices.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
        + Add Notice
    </a>

    <div class="mt-6">
        @foreach($notices as $notice)
            <div class="p-4 border rounded mb-4 bg-white dark:bg-gray-800">
                <h2 class="font-bold text-xl">{{ $notice->title }}</h2>
                <p>{{ $notice->description }}</p>

                <div class="mt-4 flex gap-2">
                    <a href="{{ route('notices.edit', $notice->id) }}"
                       class="px-3 py-1 bg-yellow-500 text-white rounded">
                        Edit
                    </a>

                    <form action="{{ route('notices.delete', $notice->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
