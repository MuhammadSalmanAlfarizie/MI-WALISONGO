@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Guru')

@section('content')

    <div class="page-heading">

        <h3>Detail Guru</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap guru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        @if ($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" class="rounded-circle mb-3" width="150"
                                height="150" style="object-fit: cover;" alt="Foto Guru">
                        @else
                            <div class="mb-3">
                                <i class="bi bi-person-circle text-secondary" style="font-size: 120px;"></i>
                            </div>
                        @endif

                        <h4>{{ $guru->nama_guru }}</h4>

                        <p class="text-muted mb-0">
                            Guru MI Walisongo
                        </p>

                        <p class="text-muted">
                            NIP: {{ $guru->nip ?? '-' }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">
                            Informasi Guru
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="35%">NIP</th>
                                    <td>{{ $guru->nip ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>{{ $guru->nama_guru }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>
                                        {{ $guru->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>
                                        {{ $guru->tanggal_lahir?->format('d-m-Y') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Nomor HP</th>
                                    <td>{{ $guru->no_hp ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $guru->email ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $guru->alamat ?? '-' }}</td>
                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>

                            <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn btn-warning">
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
