@extends('admin.admin')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">{{ $category->name }}</h1>

    <div class="mb-4">
        <span class="font-semibold">Gambar:</span><br>
        <img src="{{ $category->image_url }}" class="w-48 mt-2 rounded shadow">
    </div>

    <div class="flex space-x-2">
        <a href="{{ route('categories.edit', $category->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded">Edit</a>
        <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </div>
</div>
@endsection
