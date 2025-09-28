@extends('admin.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-header {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }
    .icon-admins { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .icon-berita { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .icon-users { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .icon-settings { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    
    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
    }
    .stats-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>
@endpush

@section('content')
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="mb-2">Selamat Datang, Admin! 👋</h1>
                    <p class="text-muted mb-0">
                        Kelola sistem Arutmin dengan mudah melalui dashboard ini.
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted">
                        <small>
                            <i class="fas fa-calendar me-1"></i>
                            {{ date('d F Y') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="card-icon icon-admins me-3">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ App\Models\Admins::count() }}</div>
                            <div class="stats-label">Total Admin</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="card-icon icon-berita me-3">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ App\Models\Berita::count() }}</div>
                            <div class="stats-label">Total Berita</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-transparent">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admins.index') }}" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-users-cog me-2"></i>
                                    Kelola Admin
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('berita.index') }}" class="btn btn-outline-success w-100">
                                    <i class="fas fa-newspaper me-2"></i>
                                    Kelola Berita
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('admins.create') }}" class="btn btn-outline-info w-100">
                                    <i class="fas fa-plus me-2"></i>
                                    Tambah Admin
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('berita.create') }}" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-edit me-2"></i>
                                    Buat Berita
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
