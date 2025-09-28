@extends('admin.admin')

@section('content')
<div class="container">
    <h1>Edit Program</h1>
    <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $program->title }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $program->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $program->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="image" class="form-control">
            @if($program->image)
                <img src="{{ asset('storage/'.$program->image) }}" width="100" class="mt-2">
            @endif
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
