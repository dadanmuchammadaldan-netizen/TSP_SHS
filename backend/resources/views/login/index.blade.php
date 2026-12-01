<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin TSP — PT Sang Hyang Seri</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/poppins/poppins.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <style>
        body.login-page {
            font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #062750 0%, #0A3D7A 55%, #2E8B57 100%);
        }
        .card-shs-login { border-top: 4px solid #F59E0B; border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-shs-login shadow-lg">
        <div class="card-header text-center" style="background: linear-gradient(90deg, #0A3D7A 0%, #2E8B57 100%); color:#fff;">
            <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="Logo TSP PT SHS" class="img-circle elevation-2 mb-2" style="width:64px; height:64px; background:#fff; padding:4px;">
            <div class="small text-warning font-weight-bold">PT SANG HYANG SERI (PERSERO)</div>
            <h4 class="font-weight-bold mb-0">Portal Admin TSP</h4>
        </div>
        <div class="card-body">
            <p class="login-box-msg small text-muted">Masuk menggunakan akun pegawai HCM (<em>read-only</em>)</p>

            @if($errors->any())
                <div class="alert alert-danger small py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="input-group mb-3">
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control" placeholder="Username atau Email HCM" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-7">
                        <div class="icheck-primary">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember" class="small font-weight-normal">Ingat saya</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <button type="submit" class="btn btn-block text-white font-weight-bold" style="background-color:#0A3D7A;">
                            Masuk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/js/adminlte.min.js') }}"></script>
</body>
</html>
