@extends('layouts.admin')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Admissions Submissions</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="min-w-full bg-white border rounded">
        <thead>
            <tr>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Phone</th>
                <th class="border px-4 py-2">Class</th>
                <th class="border px-4 py-2">Message</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($admissions as $admission)
            <tr>
                <td class="border px-4 py-2">{{ $admission->name }}</td>
                <td class="border px-4 py-2">{{ $admission->email }}</td>
                <td class="border px-4 py-2">{{ $admission->phone }}</td>
                <td class="border px-4 py-2">{{ $admission->class }}</td>
                <td class="border px-4 py-2">{{ $admission->message }}</td>
                <td class="border px-4 py-2">
                    <form action="{{ route('admin.admissions.destroy', $admission->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
