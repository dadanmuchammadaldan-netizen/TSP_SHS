<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin TSP — PT Sang Hyang Seri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #062750 0%, #0A3D7A 55%, #2E8B57 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .login-card {
            width: 100%; max-width: 440px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(90deg, #0A3D7A 0%, #2E8B57 100%);
            color: #fff;
            padding: 1.75rem 2rem;
        }
    </style>
</head>
<body class="p-3">
<div class="login-card">
    <div class="login-header">
        <div class="small text-warning fw-semibold">PT SANG HYANG SERI (PERSERO)</div>
        <h4 class="fw-bold mb-1">Portal Admin TSP</h4>
        <div class="small opacity-75">Trusted Supply Partner • Autentikasi via Akun HCM</div>
    </div>
    <div class="p-4">
        @if($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username atau Email HCM</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control" placeholder="contoh: budi.santoso" required autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
            </div>
            <button type="submit" class="btn w-100 py-2 fw-semibold text-white" style="background-color:#0A3D7A;">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Portal TSP
            </button>
        </form>
        <div class="text-center mt-3 small text-muted">
            Koneksi akun pegawai membaca DB <code>hcm</code> secara <em>read-only</em>.
        </div>
    </div>
</div>
</body>
</html>
