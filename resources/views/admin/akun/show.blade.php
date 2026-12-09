@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Akun')

@section('content')

    <div class="page-heading">
        <h3>Detail Akun</h3>
        <p class="text-subtitle text-muted">
            Informasi lengkap akun pengguna.
        </p>
    </div>

    <div class="page-content">

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <i class="bi bi-person-circle text-primary" style="font-size: 90px;"></i>

                        <h5 class="mt-3">{{ $akun->name }}</h5>

                        <p class="text-muted">{{ $akun->email }}</p>

                        <span class="badge bg-primary">
                            {{ ucfirst($akun->role) }}
                        </span>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">Informasi Akun</h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $akun->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $akun->email }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor HP</th>
                                    <td>{{ $akun->no_hp ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Role</th>
                                    <td>{{ ucfirst($akun->role) }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Registrasi</th>
                                    <td>
                                        {{ $akun->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>
                                        {{ $akun->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                @if ($akun->role === 'siswa')

                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title">Hubungan Data Siswa</h5>
                        </div>

                        <div class="card-body">

                            @if ($akun->siswa)
                                <div class="alert alert-success">
                                    Akun sudah terhubung dengan data siswa.
                                </div>

                                <table class="table">

                                    <tr>
                                        <th>NIS</th>
                                        <td>{{ $akun->siswa->nis }}</td>
                                    </tr>

                                    <tr>
                                        <th>Nama Siswa</th>
                                        <td>{{ $akun->siswa->nama_siswa }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status Siswa</th>
                                        <td>{{ $akun->siswa->status }}</td>
                                    </tr>

                                </table>

                                <a href="{{ route('admin.siswa.show', $akun->siswa->id) }}" class="btn btn-info btn-sm">
                                    Lihat Data Siswa
                                </a>
                            @else
                                <div class="alert alert-warning">
                                    Akun belum terhubung dengan data siswa.
                                    Hubungkan melalui menu Edit Akun.
                                </div>
                            @endif

                        </div>

                    </div>

                @endif

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.akun.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    @if ($akun->role === 'siswa')
                        <a href="{{ route('admin.akun.edit', $akun->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i>
                            Edit Akun
                        </a>
                    @elseif($akun->id === auth()->id())
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                            Edit Profil
                        </a>
                    @endif

                </div>

            </div>

        </div>

    </div>

@endsection
