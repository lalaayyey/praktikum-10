<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Sekolah">
    <meta name="author" content="Sisfo">
    <title>Sisfo – Login</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .card-header-brand {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2.5rem;
            text-align: center;
            color: white;
        }
        .card-header-brand h1 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin: 0;
        }
        .card-header-brand p {
            margin: 0.5rem 0 0;
            opacity: 0.85;
            font-size: 0.9rem;
        }
        .form-control-user {
            border-radius: 2rem;
            padding: 0.75rem 1.25rem;
            border: 2px solid #e3e6f0;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .form-control-user:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 2rem;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.5);
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #b7bfcc;
        }
        .input-icon input {
            padding-left: 2.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">
            <div class="card login-card border-0">
                <div class="card-header-brand">
                    <div style="font-size: 3rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-school"></i>
                    </div>
                    <h1>SISFO</h1>
                    <p>Sistem Informasi Sekolah</p>
                </div>
                <div class="card-body p-5">
                    <h5 class="text-center text-gray-700 mb-4 font-weight-bold">Masuk ke Akun Anda</h5>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group">
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input id="email" type="email"
                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}"
                                    placeholder="Alamat Email" required autocomplete="email" autofocus>
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block ml-3" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                                <input id="password" type="password"
                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                    name="password" placeholder="Password" required autocomplete="current-password">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block ml-3" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <div class="custom-control custom-checkbox ml-2">
                                <input class="custom-control-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="custom-control-label text-muted" for="remember">Ingat Saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-login btn-block text-white">
                            <i class="fas fa-sign-in-alt mr-2"></i> LOGIN
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">Belum punya akun?
                            <a href="{{ route('register') }}" style="color: #667eea; font-weight: 600;">Daftar</a>
                        </small>
                    </div>
                </div>
            </div>

            <div class="text-center mt-3">
                <small class="text-white opacity-75">&copy; {{ date('Y') }} Sisfo – Sistem Informasi Sekolah</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
