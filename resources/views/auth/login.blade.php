<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Arutmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Import Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #14532d 0%, #166534 50%, #15803d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            margin: auto;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header h2 {
            color: #14532d;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .login-header p {
            color: #065f46;
            margin: 0;
            font-weight: 500;
        }
        .form-label {
            color: #14532d;
            font-weight: 600;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #d1d5db;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #fbbf24;
            box-shadow: 0 0 0 0.2rem rgba(251, 191, 36, 0.25);
        }
        .btn-login {
            color: #14532d;
            background: #fbbf24;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            width: 100%;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #f59e0b;
            color: #14532d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4);
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 1rem;
            font-family: 'Poppins', sans-serif;
        }
        .alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .text-muted a {
            color: #14532d !important;
            font-weight: 500;
        }
        .text-muted a:hover {
            color: #f59e0b !important;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <h2>Login Admin</h2>
            <p>Masuk ke dashboard admin</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       placeholder="Masukkan email Anda"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password Anda"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-login">
                    Masuk
                </button>
            </div>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">
                <a href="{{ route('landing') }}" class="text-decoration-none">
                    ← Kembali ke Menu
                </a> | 
                <a href="{{ route('register') }}" class="text-decoration-none">
                    Daftar Akun
                </a>
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
