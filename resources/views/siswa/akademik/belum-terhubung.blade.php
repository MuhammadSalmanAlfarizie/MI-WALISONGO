@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Akun Belum Terhubung')

@section('content')

    <div class="page-heading">

        <h3>Informasi Akun</h3>

        <p class="text-subtitle text-muted">
            Status hubungan akun dengan data akademik.
        </p>

    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-body text-center py-5">

                <i class="bi bi-person-exclamation text-warning" style="font-size:100px;"></i>

                <h3 class="mt-4">
                    Akun Belum Terhubung
                </h3>

                <p class="text-muted">

                    Halo, {{ auth()->user()->name }}.

                </p>

                <p class="text-muted mx-auto" style="max-width:550px;">

                    Akun Anda belum terhubung dengan data siswa
                    yang tersedia pada sistem akademik MI Walisongo.

                    Silakan menghubungi Administrator sekolah
                    untuk melakukan verifikasi dan penghubungan akun.

                </p>

                <div class="alert alert-light-warning mx-auto" style="max-width:550px;">

                    <i class="bi bi-info-circle"></i>

                    Data akademik pribadi akan tersedia
                    setelah akun berhasil dihubungkan.

                </div>

                <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">

                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-primary">

                        <i class="bi bi-house"></i>
                        Dashboard

                    </a>

                    <a href="{{ route('profile.index') }}" class="btn btn-outline-primary">

                        <i class="bi bi-person-circle"></i>
                        Profil Saya

                    </a>

                </div>

            </div>

        </div>

    </div>

@endsection
