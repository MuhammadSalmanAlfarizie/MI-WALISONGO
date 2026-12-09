@extends('layouts.app', [
    'sidebar' => auth()->user()->role === 'admin' ? 'layouts.sidebar-admin' : 'layouts.sidebar-siswa',
])

@section('title', 'Profil Saya')

@section('content')

    <div class="page-heading">
        <h3>Profil Saya</h3>
        <p class="text-subtitle text-muted">
            Kelola informasi akun pribadi Anda.
        </p>
    </div>

    <div class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center py-5">

                        @if ($user->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($user->foto))
                            <img src="{{ route('profile.foto') }}" alt="Foto Profil" class="rounded-circle"
                                style="width:120px;height:120px;object-fit:cover;">
                        @else
                            <i class="bi bi-person-circle text-primary" style="font-size:120px;"></i>
                        @endif

                        <h4 class="mt-3">{{ $user->name }}</h4>

                        <p class="text-muted">
                            {{ ucfirst($user->role) }} MI Walisongo
                        </p>

                        <span class="badge bg-primary">
                            {{ ucfirst($user->role) }}
                        </span>

                        <hr>

                        <a href="{{ route('profile.edit') }}" class="btn btn-primary w-100">

                            <i class="bi bi-pencil-square"></i>
                            Edit Profil

                        </a>

                        <a href="{{ route('profile.password.edit') }}" class="btn btn-outline-primary w-100 mt-2">

                            <i class="bi bi-lock"></i>
                            Ubah Password

                        </a>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">Informasi Pribadi</h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>{{ $user->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $user->email }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor HP</th>
                                    <td>{{ $user->no_hp ?? 'Belum diisi' }}</td>
                                </tr>

                                <tr>
                                    <th>Role</th>
                                    <td>{{ ucfirst($user->role) }}</td>
                                </tr>

                                <tr>
                                    <th>Bergabung Sejak</th>
                                    <td>
                                        {{ $user->created_at?->format('d-m-Y') ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                @if ($user->role === 'siswa')

                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title">Status Akun Siswa</h5>
                        </div>

                        <div class="card-body">

                            @if ($user->siswa)
                                <div class="alert alert-success">
                                    Akun telah terhubung dengan data siswa.
                                </div>

                                <p>
                                    <strong>Nama Siswa:</strong>
                                    {{ $user->siswa->nama_siswa }}
                                </p>

                                <p>
                                    <strong>NIS:</strong>
                                    {{ $user->siswa->nis }}
                                </p>

                                <p class="mb-0">
                                    <strong>Status:</strong>
                                    {{ $user->siswa->status }}
                                </p>
                            @else
                                <div class="alert alert-warning mb-0">
                                    Akun belum terhubung dengan data siswa.
                                    Silakan hubungi Administrator sekolah.
                                </div>
                            @endif

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

@endsection
