@extends('admin.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar Program</h1>
        <a href="{{ route('programs.create') }}" class="btn btn-primary">+ Tambah Program</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $program)
                    <tr>
                        <td>{{ $program->title }}</td>

                        {{-- Aman jika category null --}}
                        <td>{{ optional($program->category)->name ?? 'Tidak ada kategori' }}</td>

                        <td>
                            @if(!empty($program->image))
                                {{-- Jika gambarnya disimpan di storage/app/public --}}
                                <img src="{{ asset('storage/'.$program->image) }}" alt="{{ $program->title }}" width="80">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-nowrap">
                            <a href="{{ route('programs.edit', $program) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('programs.destroy', $program) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus program ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>

                            <a href="{{ route('fotokegiatan.index', ['program' => $program->id]) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-images"></i> Kelola Foto
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada program</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tampilkan pagination bila ada --}}
    @if(method_exists($programs, 'links'))
        <div class="d-flex justify-content-end">
            {{ $programs->links() }}
        </div>
    @endif
</div>
@endsection
