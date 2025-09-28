@extends('admin.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="card">
    <div class="card-header">Detail Pesan</div>
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $pesan->nama }}</p>
        <p><strong>Email:</strong> {{ $pesan->email }}</p>
        <p><strong>Pesan:</strong> {{ $pesan->pesan }}</p>

        <hr>
        <h5>Balasan</h5>
        @if($pesan->balasan)
            <p>{{ $pesan->balasan }}</p>
        @else
            <form action="{{ route('pesan.reply', $pesan) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="balasan" class="form-control" rows="4" placeholder="Tulis balasan..."></textarea>
                </div>
                <button type="submit" class="btn btn-success">Kirim Balasan</button>
            </form>
        @endif
    </div>
</div>
@endsection
