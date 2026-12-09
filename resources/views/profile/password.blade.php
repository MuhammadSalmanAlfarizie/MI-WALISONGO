@extends('layouts.app', [
    'sidebar' => auth()->user()->role === 'admin' ? 'layouts.sidebar-admin' : 'layouts.sidebar-siswa',
])

@section('title', 'Ubah Password')

@section('content')

    <div class="page-heading">
        <h3>Ubah Password</h3>
        <p class="text-subtitle text-muted">
            Perbarui password untuk menjaga keamanan akun.
        </p>
    </div>

    <div class="page-content">

        <div class="row">

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">Form Ubah Password</h5>
                    </div>

                    <div class="card-body">

                        @if ($errors->any())

                            <div class="alert alert-danger">

                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>

                        @endif

                        <form method="POST" action="{{ route('profile.password.update') }}">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label for="current_password">
                                    Password Lama
                                </label>

                                <input type="password" id="current_password" name="current_password" class="form-control"
                                    autocomplete="current-password" required>

                            </div>

                            <div class="mb-3">

                                <label for="password">
                                    Password Baru
                                </label>

                                <input type="password" id="password" name="password" class="form-control" minlength="8"
                                    maxlength="72" autocomplete="new-password" required>

                            </div>

                            <div class="mb-3">

                                <label for="password_confirmation">
                                    Konfirmasi Password Baru
                                </label>

                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" autocomplete="new-password" required>

                            </div>

                            <div class="alert alert-light-info">

                                <i class="bi bi-shield-check"></i>

                                Gunakan password yang kuat dan berbeda
                                dari password akun lainnya.

                            </div>

                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                                    Kembali
                                </a>

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-lock"></i>
                                    Ubah Password

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
