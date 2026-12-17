<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #052e16 0%, #14532d 55%, #1a2e05 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            width: 100%; max-width: 420px;
            border-radius: 1.2rem; border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }
        .login-card .card-header {
            background: #facc15; color: #422006;
            font-weight: 700; text-align: center; border-radius: 1.2rem 1.2rem 0 0 !important;
        }
        .form-control:focus { border-color: #166534; box-shadow: 0 0 0 .2rem rgba(22,101,52,.25); }
        .btn-login { background: #166534; border-color: #166534; }
        .btn-login:hover { background: #14532d; }
    </style>
</head>
<body>
<div class="login-card card">
    <div class="card-header py-3">
        <i class="bi bi-p-circle-fill"></i> SISTEM MANAJEMEN PARKIR
    </div>
    <div class="card-body p-4">
        <p class="text-muted text-center mb-4">Silakan masuk untuk melanjutkan</p>

        @if($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-login btn-success w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
        <p class="text-center text-muted mt-4 mb-0" style="font-size:.85rem">
            Tugas Besar PBO - Laravel | Tema 29
        </p>
    </div>
</div>
</body>
</html>
