<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Arutmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .berita-image {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 15px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .berita-content {
            line-height: 1.8;
            font-size: 1.1rem;
        }
        .berita-meta {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard Admin
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>
                        {{ auth()->user()->email }}
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali ke Daftar
                    </a>
                    <div>
                        <a href="{{ route('berita.edit', $berita) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Edit
                        </a>
                        <form method="POST" 
                              action="{{ route('berita.destroy', $berita) }}" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="card">
                    <div class="card-body">
                        <!-- Berita Meta -->
                        <div class="berita-meta">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        Dibuat: {{ $berita->created_at->format('d F Y, H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    @if($berita->updated_at != $berita->created_at)
                                        <small class="text-muted">
                                            <i class="fas fa-edit me-1"></i>
                                            Diupdate: {{ $berita->updated_at->format('d F Y, H:i') }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            @if($berita->sumber && $berita->judul_sumber)
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <small class="text-muted">
                                            <i class="fas fa-external-link-alt me-1"></i>
                                            Sumber: 
                                            <a href="{{ $berita->sumber }}" 
                                               target="_blank" 
                                               rel="noopener noreferrer"
                                               class="text-decoration-none">
                                                {{ $berita->judul_sumber }}
                                                <i class="fas fa-external-link-alt ms-1" style="font-size: 0.8em;"></i>
                                            </a>
                                        </small>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Berita Title -->
                        <h1 class="mb-4">{{ $berita->judul }}</h1>

                        <!-- Berita Image -->
                        @if($berita->gambar)
                            <div class="text-center mb-4">
                                <img src="{{ $berita->gambar_url }}" 
                                     alt="{{ $berita->judul }}" 
                                     class="berita-image">
                            </div>
                        @endif

                        <!-- Berita Content -->
                        <div class="berita-content">
                            {!! nl2br(e($berita->isi)) !!}
                        </div>
                    </div>
                </div>

                <!-- Back to List Button -->
                <div class="text-center mt-4">
                    <a href="{{ route('berita.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-1"></i>
                        Lihat Semua Berita
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>