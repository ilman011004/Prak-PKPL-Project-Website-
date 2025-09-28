<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Arutmin</title>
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
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn {
            border-radius: 10px;
        }
        .current-image, .preview-image {
            max-width: 200px;
            max-height: 150px;
            border-radius: 10px;
            margin-top: 10px;
            object-fit: contain;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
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
                <div class="card">
                    <div class="card-header bg-white">
                        <h4 class="mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Edit Berita
                        </h4>
                        <small class="text-muted">Edit informasi berita</small>
                    </div>
                    
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i>Terjadi kesalahan:</h6>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('berita.update', $berita) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">
                                    <i class="fas fa-heading me-1"></i>
                                    Judul Berita
                                </label>
                                <input type="text" 
                                       class="form-control @error('judul') is-invalid @enderror" 
                                       id="judul" 
                                       name="judul" 
                                       value="{{ old('judul', $berita->judul) }}" 
                                       placeholder="Masukkan judul berita..."
                                       required>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="isi" class="form-label">
                                    <i class="fas fa-align-left me-1"></i>
                                    Isi Berita
                                </label>
                                <textarea class="form-control @error('isi') is-invalid @enderror" 
                                          id="isi" 
                                          name="isi" 
                                          rows="8" 
                                          placeholder="Tuliskan isi berita..."
                                          required>{{ old('isi', $berita->isi) }}</textarea>
                                @error('isi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="judul_sumber" class="form-label">
                                        <i class="fas fa-newspaper me-1"></i>
                                        Judul Sumber <small class="text-muted">(Opsional)</small>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('judul_sumber') is-invalid @enderror" 
                                           id="judul_sumber" 
                                           name="judul_sumber" 
                                           value="{{ old('judul_sumber', $berita->judul_sumber) }}" 
                                           placeholder="Contoh: Kompas.com">
                                    @error('judul_sumber')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="sumber" class="form-label">
                                        <i class="fas fa-link me-1"></i>
                                        Link Sumber <small class="text-muted">(Opsional)</small>
                                    </label>
                                    <input type="url" 
                                           class="form-control @error('sumber') is-invalid @enderror" 
                                           id="sumber" 
                                           name="sumber" 
                                           value="{{ old('sumber', $berita->sumber) }}" 
                                           placeholder="https://example.com/artikel">
                                    @error('sumber')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Jika salah satu diisi, maka keduanya harus diisi
                                </small>
                            </div>

                            <div class="mb-4">
                                <label for="gambar" class="form-label">
                                    <i class="fas fa-image me-1"></i>
                                    Gambar Berita
                                </label>
                                
                                @if($berita->gambar)
                                    <div class="mb-2">
                                        <small class="text-muted">Gambar saat ini:</small><br>
                                        <img src="{{ $berita->gambar_url }}" 
                                             alt="{{ $berita->judul }}" 
                                             class="current-image">
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       class="form-control @error('gambar') is-invalid @enderror" 
                                       id="gambar" 
                                       name="gambar" 
                                       accept="image/*"
                                       onchange="previewImage(this)">
                                <small class="form-text text-muted">
                                    Format yang didukung: JPG, JPEG, PNG, GIF. Maksimal 40MB. Kosongkan jika tidak ingin mengubah gambar.
                                </small>
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="imagePreview"></div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('berita.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Kembali
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-1"></i>
                                    Update Berita
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'mt-2';
                    div.innerHTML = '<small class="text-muted">Preview gambar baru:</small><br>';
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-image';
                    img.alt = 'Preview';
                    
                    div.appendChild(img);
                    preview.appendChild(div);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>