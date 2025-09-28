@extends('admin.admin')

@section('title', 'Kelola Pesan')

@section('content')
<div class="card">
    <div class="card-header">Daftar Pesan</div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesans as $pesan)
                <tr>
                    <td>{{ $pesan->nama }}</td>
                    <td>{{ $pesan->email }}</td>
                    <td>{{ Str::limit($pesan->pesan, 50) }}</td>
                    <td>
                        @if($pesan->balasan)
                            <span class="badge bg-success">Sudah Dibalas</span>
                        @else
                            <span class="badge bg-warning">Belum Dibalas</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pesan.show', $pesan) }}" class="btn btn-sm btn-info">Detail</a>
                        <form action="{{ route('pesan.destroy', $pesan) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pesan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
