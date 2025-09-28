@extends('admin.admin')

@section('title', 'Kelola Berita')

@push('styles')
<style>
    .berita-image {
        width: 80px;
        height: 60px;
        object-fit: contain;
        border-radius: 8px;
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
    }

    .btn-action {
        margin: 2px;
    }

    .btn-group .btn {
        border-radius: 6px !important;
        margin: 0 1px;
    }

    .btn-group .btn:first-child {
        margin-left: 0;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kelola Berita</h1>
    <a href="{{ route('berita.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Berita
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-newspaper"></i> Daftar Berita
        </h6>
    </div>
    <div class="card-body">
        @if($berita->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="100">Gambar</th>
                        <th>Judul</th>
                        <th width="120">Sumber</th>
                        <th width="150">Tanggal</th>
                        <th width="150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($berita as $item)
                    <tr>
                        <td>
                            <img src="{{ $item->gambar_url }}"
                                alt="{{ $item->judul }}"
                                class="berita-image">
                        </td>
                        <td>
                            <h6 class="mb-1">{{ Str::limit($item->judul, 50) }}</h6>
                            <small class="text-muted">
                                {{ Str::limit(strip_tags($item->isi), 80) }}
                            </small>
                        </td>
                        <td>
                            @if($item->sumber && $item->judul_sumber)
                            <small>
                                <a href="{{ $item->sumber }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-decoration-none"
                                    title="{{ $item->sumber }}">
                                    {{ Str::limit($item->judul_sumber, 15) }}
                                    <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7em;"></i>
                                </a>
                            </small>
                            @else
                            <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>
                            <small>
                                {{ $item->created_at->format('d/m/Y') }}<br>
                                <span class="text-muted">{{ $item->created_at->format('H:i') }}</span>
                            </small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('berita.show', $item) }}"
                                    class="btn btn-sm btn-info"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('berita.edit', $item) }}"
                                    class="btn btn-sm btn-warning"
                                    title="Edit Berita">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-danger delete-btn"
                                    title="Hapus Berita"
                                    data-id="{{ $item->id }}"
                                    data-title="{{ e($item->judul) }}">
                                    <i class="fas fa-trash"></i>
                                </button>

                                <!-- Hidden form for delete -->
                                <form id="delete-form-{{ $item->id }}"
                                    method="POST"
                                    action="{{ route('berita.destroy', $item) }}"
                                    style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada berita</h5>
            <p class="text-muted">Mulai dengan menambahkan berita pertama Anda</p>
            <a href="{{ route('berita.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Berita Pertama
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Handle delete confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.delete-btn');

        deleteButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const title = this.getAttribute('data-title');

                if (confirm(`Yakin ingin menghapus berita "${title}"?\n\nTindakan ini tidak dapat dibatalkan.`)) {
    document.getElementById('delete-form-' + id).submit();
}

            });
        });
    });
</script>
@endpush