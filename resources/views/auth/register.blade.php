<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - MI Walisongo</title>

    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/app.css') }}">

    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/app-dark.css') }}">

    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/auth.css') }}">
</head>

<body>

    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    <div id="auth">

        <div class="row h-100">

            <div class="col-lg-5 col-12">

                <div id="auth-left">

                    <div class="auth-logo">
                        <a href="{{ route('login') }}">
                            <h3>MI Walisongo</h3>
                        </a>
                    </div>

                    <h1 class="auth-title">Register</h1>

                    <p class="auth-subtitle mb-5">
                        Daftarkan akun siswa untuk mengakses sistem akademik.
                    </p>

                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('register.process') }}" method="POST">

                        @csrf

                        {{-- Nama Lengkap --}}
                        <div class="form-group position-relative has-icon-left mb-4">

                            <input type="text" name="name" class="form-control form-control-xl"
                                placeholder="Nama Lengkap" value="{{ old('name') }}" autocomplete="name" required>

                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>

                        </div>

                        {{-- Email --}}
                        <div class="form-group position-relative has-icon-left mb-4">

                            <input type="email" name="email" class="form-control form-control-xl"
                                placeholder="Email" value="{{ old('email') }}" autocomplete="email" required>

                            <div class="form-control-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                        </div>

                        {{-- Password --}}
                        <div class="form-group position-relative has-icon-left mb-4">

                            <input type="password" name="password" class="form-control form-control-xl"
                                placeholder="Password" autocomplete="new-password" minlength="8" required>

                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>

                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="form-group position-relative has-icon-left mb-4">

                            <input type="password" name="password_confirmation" class="form-control form-control-xl"
                                placeholder="Konfirmasi Password" autocomplete="new-password" minlength="8" required>

                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5">
                            Daftar
                        </button>

                    </form>

                    <div class="text-center mt-5 text-lg fs-4">

                        <p class="text-gray-600">
                            Sudah memiliki akun?

                            <a href="{{ route('login') }}" class="font-bold">
                                Login
                            </a>
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-lg-7 d-none d-lg-block">

                <div id="auth-right"></div>

            </div>

        </div>

    </div>

</body>

</html>
