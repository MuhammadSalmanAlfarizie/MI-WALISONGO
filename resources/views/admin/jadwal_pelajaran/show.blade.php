@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Jadwal Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Detail Jadwal Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap jadwal pembelajaran.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <i class="bi bi-calendar-week text-primary" style="font-size: 90px;"></i>

                        <h4 class="mt-3">
                            {{ $jadwalPelajaran->mataPelajaran->nama_mapel }}
                        </h4>

                        <p class="text-muted">
                            {{ $jadwalPelajaran->mataPelajaran->kode_mapel }}
                        </p>

                        <span class="badge bg-primary">
                            {{ $jadwalPelajaran->kelas->nama_kelas }}
                        </span>

                        <hr>

                        <h5>{{ $jadwalPelajaran->hari }}</h5>

                        <h4 class="text-primary">
                            {{ substr($jadwalPelajaran->jam_mulai, 0, 5) }}
                            -
                            {{ substr($jadwalPelajaran->jam_selesai, 0, 5) }}
                        </h4>

                        <p class="mb-0">
                            Semester {{ $jadwalPelajaran->semester }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">
                            Informasi Jadwal
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="40%">Mata Pelajaran</th>
                                    <td>
                                        {{ $jadwalPelajaran->mataPelajaran->nama_mapel }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Kode Mata Pelajaran</th>
                                    <td>
                                        {{ $jadwalPelajaran->mataPelajaran->kode_mapel }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Guru Pengajar</th>
                                    <td>
                                        {{ $jadwalPelajaran->guru->nama_guru }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Kelas</th>
                                    <td>
                                        {{ $jadwalPelajaran->kelas->nama_kelas }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tingkat</th>
                                    <td>
                                        {{ $jadwalPelajaran->kelas->tingkat }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Wali Kelas</th>
                                    <td>
                                        {{ $jadwalPelajaran->kelas->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tahun Ajaran</th>
                                    <td>
                                        {{ $jadwalPelajaran->kelas->tahunAjaran->nama_tahun_ajaran }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Semester</th>
                                    <td>{{ $jadwalPelajaran->semester }}</td>
                                </tr>

                                <tr>
                                    <th>Hari</th>
                                    <td>{{ $jadwalPelajaran->hari }}</td>
                                </tr>

                                <tr>
                                    <th>Jam Mulai</th>
                                    <td>
                                        {{ substr($jadwalPelajaran->jam_mulai, 0, 5) }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Jam Selesai</th>
                                    <td>
                                        {{ substr($jadwalPelajaran->jam_selesai, 0, 5) }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Tahun Ajaran</th>
                                    <td>
                                        @if ($jadwalPelajaran->kelas->tahunAjaran->status)
                                            <span class="badge bg-success">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Riwayat
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>
                                        {{ $jadwalPelajaran->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>
                                        {{ $jadwalPelajaran->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.jadwal_pelajaran.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>

                            @if ($jadwalPelajaran->kelas->tahunAjaran->status)
                                <a href="{{ route('admin.jadwal_pelajaran.edit', $jadwalPelajaran->id) }}"
                                    class="btn btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit Jadwal
                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
