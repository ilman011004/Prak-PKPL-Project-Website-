@extends('admin.admin')

@section('content')
<div class="container">
    <h2>Tambah Foto Kegiatan untuk {{ $program->title }}</h2>
    <form action="{{ route('programs.fotokegiatan.store', $program) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Caption</label>
            <input type="text" name="caption" class="form-control">
        </div>
        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
