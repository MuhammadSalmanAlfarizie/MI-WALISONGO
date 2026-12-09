@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Mata Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Detail Mata Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap mata pelajaran MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Ringkasan Mata Pelajaran -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <div class="mb-3">

                            <i class="bi bi-book-fill text-primary" style="font-size: 85px;"></i>

                        </div>

                        <h4>
                            {{ $mataPelajaran->nama_mapel }}
                        </h4>

                        <span class="badge bg-primary">

                            {{ $mataPelajaran->kode_mapel }}

                        </span>

                    </div>

                </div>

                <!-- Jumlah Jadwal -->
                <div class="card">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Jumlah Jadwal Pelajaran
                        </h6>

                        <h2 class="text-primary">
                            {{ $mataPelajaran->jadwal_pelajaran_count }}
                        </h2>

                        <p class="text-muted mb-0">

                            Jadwal yang menggunakan mata pelajaran ini.

                        </p>

                    </div>

                </div>

            </div>

            <!-- Informasi Mata Pelajaran -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Informasi Mata Pelajaran
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>

                                    <th width="40%">
                                        Kode Mata Pelajaran
                                    </th>

                                    <td>
                                        {{ $mataPelajaran->kode_mapel }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Nama Mata Pelajaran</th>

                                    <td>
                                        {{ $mataPelajaran->nama_mapel }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Keterangan</th>

                                    <td style="white-space: pre-wrap;">{{ $mataPelajaran->keterangan ?? '-' }}</td>

                                </tr>

                                <tr>

                                    <th>Jumlah Jadwal</th>

                                    <td>
                                        {{ $mataPelajaran->jadwal_pelajaran_count }}
                                        Jadwal
                                    </td>

                                </tr>

                                <tr>

                                    <th>Status Penjadwalan</th>

                                    <td>

                                        @if ($mataPelajaran->jadwal_pelajaran_count > 0)
                                            <span class="badge bg-success">
                                                Sudah Terjadwal
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Belum Terjadwal
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                                <tr>

                                    <th>Tanggal Dibuat</th>

                                    <td>
                                        {{ $mataPelajaran->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>Terakhir Diperbarui</th>

                                    <td>
                                        {{ $mataPelajaran->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>

                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.mata_pelajaran.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            <a href="{{ route('admin.mata_pelajaran.edit', $mataPelajaran->id) }}" class="btn btn-warning">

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
