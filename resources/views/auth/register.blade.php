<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Arutmin</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-green-900 via-green-700 to-green-600 min-h-screen flex items-center justify-center p-4">

    <div class="register-card bg-white rounded-2xl shadow-xl p-4 w-full max-w-md">
        <div class="register-header text-center mb-6">
            <h2 class="text-2xl font-bold text-green-900">Daftar Akun</h2>
            <p class="text-green-700 font-medium">Buat akun admin baru</p>
        </div>

        {{-- Error Validation --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-lg mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label text-green-900 font-semibold">Nama Lengkap</label>
                <input type="text" 
                       class="form-control rounded-lg border-2 border-gray-300 focus:border-yellow-400 focus:ring focus:ring-yellow-200 transition 
                       @error('name') is-invalid @enderror" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       placeholder="Masukkan nama lengkap Anda"
                       required>
                @error('name')
                    <div class="invalid-feedback text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label text-green-900 font-semibold">Email</label>
                <input type="email" 
                       class="form-control rounded-lg border-2 border-gray-300 focus:border-yellow-400 focus:ring focus:ring-yellow-200 transition
                       @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="Masukkan email Anda"
                       required>
                @error('email')
                    <div class="invalid-feedback text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label text-green-900 font-semibold">Password</label>
                <input type="password" 
                       class="form-control rounded-lg border-2 border-gray-300 focus:border-yellow-400 focus:ring focus:ring-yellow-200 transition
                       @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password"
                       required>
                @error('password')
                    <div class="invalid-feedback text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label text-green-900 font-semibold">Konfirmasi Password</label>
                <input type="password" 
                       class="form-control rounded-lg border-2 border-gray-300 focus:border-yellow-400 focus:ring focus:ring-yellow-200 transition"
                       id="password_confirmation" 
                       name="password_confirmation" 
                       placeholder="Ulangi password"
                       required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn w-full py-2 font-bold text-green-900 bg-yellow-400 rounded-lg shadow-md hover:bg-yellow-500 hover:-translate-y-0.5 hover:shadow-lg transition">
                    Daftar
                </button>
            </div>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                <a href="{{ route('landing') }}" class="text-green-900 font-medium hover:text-yellow-500 transition">
                    ← Kembali ke Menu
                </a> | 
                <a href="{{ route('login') }}" class="text-green-900 font-medium hover:text-yellow-500 transition">
                    Sudah punya akun? Login
                </a>
            </small>
        </div>
    </div>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
