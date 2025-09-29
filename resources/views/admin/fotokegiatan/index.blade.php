@extends('admin.admin')

@section('content')
<div class="container">
    <h2>Kelola Foto Kegiatan: {{ $program->title }}</h2>

    <a href="{{ route('fotokegiatan.create', $program) }}" class="btn btn-primary mb-3">
        Tambah Foto
    </a>

    <div class="row">
        @forelse($fotos as $foto)
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-img-container">
                        <img src="{{ asset('storage/'.$foto->image) }}" class="card-img-top fixed-img">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p class="flex-grow-1">{{ $foto->caption }}</p>
                        <div>
                            <a href="{{ route('fotokegiatan.edit', [$program, $foto]) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('fotokegiatan.destroy', [$program, $foto]) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus foto ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada foto kegiatan.</p>
        @endforelse
    </div>
</div>

{{-- Tambahkan style khusus --}}
<style>
    .card-img-container {
        width: 100%;
        height: 200px; /* tinggi seragam */
        overflow: hidden;
    }
    .fixed-img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* gambar menyesuaikan tanpa distorsi */
    }
</style>
@endsection
