@extends('admin.admin')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $program->title }}</h1>

    <div class="mb-4">
        <span class="font-semibold">Kategori:</span> {{ $program->category->name }}
    </div>

    <div class="mb-4">
        <span class="font-semibold">Deskripsi:</span>
        <p class="bg-gray-100 p-4 rounded mt-2">{!! nl2br(e($program->description)) !!}</p>
    </div>

    <div class="flex space-x-2">
        <a href="{{ route('programs.edit', $program->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">Edit</a>
        <a href="{{ route('programs.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </div>
</div>
@endsection
