@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Tahun Ajaran')

@section('content')

    <div class="page-heading">

        <h3>Detail Tahun Ajaran</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap tahun ajaran MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Ringkasan Tahun Ajaran -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <div class="mb-3">

                            <i class="bi bi-calendar-event text-primary" style="font-size: 90px;"></i>

                        </div>

                        <h3>
                            {{ $tahunAjaran->nama_tahun_ajaran }}
                        </h3>

                        <p class="text-muted">

                            Semester {{ $tahunAjaran->semester_aktif }}

                        </p>

                        @if ($tahunAjaran->status)
                            <span class="badge bg-success">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Nonaktif
                            </span>
                        @endif

                    </div>

                </div>

                <!-- Jumlah Kelas -->
                <div class="card">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Jumlah Kelas
                        </h6>

                        <h2 class="text-primary">

                            {{ $tahunAjaran->kelas_count }}

                        </h2>

                        <p class="text-muted mb-0">

                            Kelas terdaftar pada tahun ajaran ini.

                        </p>

                    </div>

                </div>

            </div>

            <!-- Detail Tahun Ajaran -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Informasi Tahun Ajaran
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>

                                    <th width="40%">
                                        Tahun Ajaran
                                    </th>

                                    <td>
                                        {{ $tahunAjaran->nama_tahun_ajaran }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Tanggal Mulai</th>

                                    <td>
                                        {{ $tahunAjaran->tanggal_mulai->format('d-m-Y') }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Tanggal Selesai</th>

                                    <td>
                                        {{ $tahunAjaran->tanggal_selesai->format('d-m-Y') }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Semester Aktif</th>

                                    <td>
                                        {{ $tahunAjaran->semester_aktif }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Status</th>

                                    <td>

                                        @if ($tahunAjaran->status)
                                            <span class="badge bg-success">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Nonaktif
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                                <tr>

                                    <th>Jumlah Kelas</th>

                                    <td>
                                        {{ $tahunAjaran->kelas_count }} Kelas
                                    </td>

                                </tr>

                                <tr>

                                    <th>Tanggal Dibuat</th>

                                    <td>
                                        {{ $tahunAjaran->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Terakhir Diperbarui</th>

                                    <td>
                                        {{ $tahunAjaran->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>

                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.tahun_ajaran.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            <a href="{{ route('admin.tahun_ajaran.edit', $tahunAjaran->id) }}" class="btn btn-warning">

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
