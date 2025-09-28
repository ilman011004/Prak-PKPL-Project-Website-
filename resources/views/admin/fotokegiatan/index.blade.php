@extends('admin.admin')

@section('content')
<div class="container">
    <h2>Kelola Foto Kegiatan: {{ $program->title }}</h2>

    <a href="{{ route('programs.fotokegiatan.create', $program) }}" class="btn btn-primary mb-3">
        Tambah Foto
    </a>

    <div class="row">
        @forelse($fotos as $foto)
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img src="{{ asset('storage/'.$foto->image) }}" class="card-img-top">
                    <div class="card-body">
                        <p>{{ $foto->caption }}</p>
                        <a href="{{ route('programs.fotokegiatan.edit', [$program, $foto]) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('programs.fotokegiatan.destroy', [$program, $foto]) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus foto ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada foto kegiatan.</p>
        @endforelse
    </div>
</div>
@endsection
