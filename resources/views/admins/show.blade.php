@extends('admin.admin')

@section('title', 'Detail Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Admin</h1>
    <div>
        <a href="{{ route('admins.index') }}" class="btn btn-secondary me-2">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('admins.edit', $admin->id) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Admin
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user"></i> Informasi Admin
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; font-size: 48px;">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>
                        @if(auth('admin')->id() == $admin->id)
                            <span class="badge bg-success mt-3">
                                <i class="fas fa-user-check"></i> Akun Anda
                            </span>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <td width="140"><strong>Nama Lengkap</strong></td>
                                <td>: {{ $admin->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>: {{ $admin->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: <span class="badge bg-success"><i class="fas fa-check"></i> Aktif</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Dibuat</strong></td>
                                <td>: {{ $admin->created_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                            <tr>
                                <td><strong>Terakhir Diupdate</strong></td>
                                <td>: {{ $admin->updated_at->format('d F Y, H:i') }} WIB</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cogs"></i> Aksi
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admins.edit', $admin->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Admin
                    </a>
                    
                    @if(auth('admin')->id() != $admin->id)
                        <button type="button" 
                                class="btn btn-danger" 
                                onclick="confirmDelete({{ $admin->id }}, '{{ $admin->name }}')">
                            <i class="fas fa-trash"></i> Hapus Admin
                        </button>
                    @else
                        <button type="button" 
                                class="btn btn-secondary" 
                                title="Tidak dapat menghapus akun sendiri"
                                disabled>
                            <i class="fas fa-ban"></i> Tidak Dapat Dihapus
                        </button>
                        <small class="text-muted text-center mt-2">
                            <i class="fas fa-info-circle"></i>
                            Anda tidak dapat menghapus akun sendiri
                        </small>
                    @endif
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-bar"></i> Aktivitas
                </h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="mb-3">
                        <h4 class="text-primary">
                            {{ \Carbon\Carbon::parse($admin->created_at)->diffInDays(now()) }}
                        </h4>
                        <small class="text-muted">Hari bergabung</small>
                    </div>
                    
                    <div class="mb-3">
                        <h5 class="text-success">Aktif</h5>
                        <small class="text-muted">Status akun</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus admin <strong id="adminName"></strong>?</p>
                <p class="text-muted small">
                    <i class="fas fa-info-circle"></i>
                    Tindakan ini tidak dapat dibatalkan. Admin yang dihapus akan kehilangan akses ke sistem.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(adminId, adminName) {
    document.getElementById('adminName').textContent = adminName;
    document.getElementById('deleteForm').action = `/admins/${adminId}`;
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}
</script>
@endpush
