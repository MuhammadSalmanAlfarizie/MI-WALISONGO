@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Siswa')

@section('content')

    <div class="page-heading">

        <h3>Detail Siswa</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap siswa MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Profil Siswa -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        @if ($siswa->foto)
                            <img src="{{ route('admin.siswa.foto', $siswa->id) }}" width="150" height="150"
                                class="rounded-circle mb-3" style="object-fit: cover;" alt="Foto Siswa">
                        @else
                            <div class="mb-3">

                                <i class="bi bi-person-circle text-secondary" style="font-size: 120px;"></i>

                            </div>
                        @endif

                        <h4>{{ $siswa->nama_siswa }}</h4>

                        <p class="text-muted mb-2">
                            NIS: {{ $siswa->nis }}
                        </p>

                        @if ($siswa->status === 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                        @elseif($siswa->status === 'Lulus')
                            <span class="badge bg-primary">Lulus</span>
                        @else
                            <span class="badge bg-warning">Pindah</span>
                        @endif

                    </div>

                </div>

                <!-- Informasi Akun -->
                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">Akun Login</h5>

                    </div>

                    <div class="card-body">

                        @if ($siswa->user)
                            <p>
                                <strong>Nama Akun</strong><br>
                                {{ $siswa->user->name }}
                            </p>

                            <p>
                                <strong>Email</strong><br>
                                {{ $siswa->user->email }}
                            </p>

                            <span class="badge bg-success">
                                Akun Terhubung
                            </span>
                        @else
                            <p class="text-muted">
                                Siswa belum terhubung dengan akun login.
                            </p>

                            <span class="badge bg-secondary">
                                Belum Terhubung
                            </span>
                        @endif

                    </div>

                </div>

            </div>

            <!-- Detail Identitas -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Identitas Siswa
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="35%">NIS</th>
                                    <td>{{ $siswa->nis }}</td>
                                </tr>

                                <tr>
                                    <th>NISN</th>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>{{ $siswa->nama_siswa }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>
                                        {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tempat Lahir</th>
                                    <td>{{ $siswa->tempat_lahir ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>
                                        {{ $siswa->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $siswa->alamat ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>{{ $siswa->status }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                <!-- Informasi Orang Tua -->
                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Informasi Orang Tua / Wali
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="35%">Nama Orang Tua</th>
                                    <td>{{ $siswa->nama_orang_tua ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor HP</th>
                                    <td>{{ $siswa->no_hp_orang_tua ?? '-' }}</td>
                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning">

                                <i class="bi bi-pencil-square"></i>
                                Edit Data

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
