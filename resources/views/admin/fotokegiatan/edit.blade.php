@extends('admin.admin')

@section('content')
<div class="container">
    <h2>Edit Foto Kegiatan untuk {{ $program->title }}</h2>
    <form action="{{ route('fotokegiatan.update', [$program, $foto]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <img src="{{ asset('storage/'.$foto->image) }}" class="img-thumbnail mb-2" width="200">
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label>Caption</label>
            <input type="text" name="caption" class="form-control" value="{{ $foto->caption }}">
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
