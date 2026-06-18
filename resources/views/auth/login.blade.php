<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Sekolah">
    <title>Sisfo – Login</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper { width: 100%; max-width: 440px; padding: 1rem; }
        .login-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #4e54c8 0%, #8f94fb 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }
        .login-header .brand-icon { font-size: 3rem; margin-bottom: 0.75rem; }
        .login-header h1 { font-size: 2rem; font-weight: 900; letter-spacing: 3px; margin: 0; }
        .login-header p  { margin: 0.5rem 0 0; opacity: 0.8; font-size: 0.875rem; }
        .login-body { padding: 2.5rem 2rem; }
        .login-body h5 {
            font-size: 1rem; font-weight: 800; color: #3d3d5c;
            text-align: center; margin-bottom: 1.5rem;
        }
        .input-group-icon { position: relative; }
        .input-group-icon .icon {
            position: absolute; left: 1rem; top: 50%;
            transform: translateY(-50%); color: #b7bfcc; z-index: 10;
        }
        .input-group-icon input { padding-left: 2.75rem; }
        .form-control {
            border-radius: 0.75rem;
            border: 2px solid #e9ecef;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #4e54c8;
            box-shadow: 0 0 0 0.2rem rgba(78,84,200,0.15);
        }
        .form-control.is-invalid { border-color: #e74c3c; }
        .btn-login {
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            border: none;
            border-radius: 0.75rem;
            padding: 0.8rem;
            font-weight: 800;
            font-size: 0.95rem;
            letter-spacing: 1px;
            color: white;
            width: 100%;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(78,84,200,0.45);
        }
        .custom-control-label { font-size: 0.875rem; color: #6c757d; cursor: pointer; }
        .login-footer { text-align: center; margin-top: 1.25rem; font-size: 0.85rem; color: #9a9ab0; }
        .login-footer a { color: #4e54c8; font-weight: 700; text-decoration: none; }
        .copyright { text-align: center; margin-top: 1.5rem; color: rgba(255,255,255,0.65); font-size: 0.75rem; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon"><i class="fas fa-school"></i></div>
            <h1>SISFO</h1>
            <p>Sistem Informasi Sekolah</p>
        </div>
        <div class="login-body">
            <h5>Masuk ke Akun Anda</h5>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <div class="input-group-icon">
                        <i class="fas fa-envelope icon"></i>
                        <input id="email" type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               placeholder="Alamat Email" required autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger mt-1 ml-1" style="font-size:0.8rem;">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="input-group-icon">
                        <i class="fas fa-lock icon"></i>
                        <input id="password" type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password" placeholder="Password" required autocomplete="current-password">
                    </div>
                    @error('password')
                        <div class="text-danger mt-1 ml-1" style="font-size:0.8rem;">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group d-flex align-items-center justify-content-between">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="remember">Ingat Saya</label>
                    </div>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size:0.8rem; color:#4e54c8; font-weight:600;">Lupa Password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i> MASUK
                </button>
            </form>

            <div class="login-footer">
                Belum punya akun?
                @if(Route::has('register'))
                    <a href="{{ route('register') }}">Daftar Sekarang</a>
                @endif
            </div>
        </div>
    </div>
    <div class="copyright">&copy; {{ date('Y') }} Sisfo – All rights reserved.</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
