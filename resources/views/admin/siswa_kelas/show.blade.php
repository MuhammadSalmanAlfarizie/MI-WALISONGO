@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Penempatan Siswa')

@section('content')

    <div class="page-heading">

        <h3>Detail Penempatan Siswa</h3>

        <p class="text-subtitle text-muted">
            Informasi penempatan dan riwayat kelas siswa.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Profil Siswa -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <div class="mb-3">

                            @if ($siswaKelas->siswa->foto)
                                <img src="{{ route('admin.siswa.foto', $siswaKelas->siswa->id) }}" class="rounded-circle"
                                    width="120" height="120" style="object-fit: cover;" alt="Foto siswa">
                            @else
                                <i class="bi bi-person-circle text-primary" style="font-size: 110px;"></i>
                            @endif

                        </div>

                        <h4>
                            {{ $siswaKelas->siswa->nama_siswa }}
                        </h4>

                        <p class="text-muted">
                            NIS: {{ $siswaKelas->siswa->nis }}
                        </p>

                        @if ($siswaKelas->siswa->status === 'Aktif')
                            <span class="badge bg-success">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $siswaKelas->siswa->status }}
                            </span>
                        @endif

                        <hr>

                        <h6 class="text-muted">
                            Kelas pada Penempatan Ini
                        </h6>

                        <h4 class="text-primary">
                            {{ $siswaKelas->kelas->nama_kelas }}
                        </h4>

                        <p class="mb-0">
                            {{ $siswaKelas->kelas->tahunAjaran->nama_tahun_ajaran }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Detail Penempatan -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Informasi Penempatan
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="40%">NIS</th>
                                    <td>{{ $siswaKelas->siswa->nis }}</td>
                                </tr>

                                <tr>
                                    <th>NISN</th>
                                    <td>{{ $siswaKelas->siswa->nisn ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Siswa</th>
                                    <td>{{ $siswaKelas->siswa->nama_siswa }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>
                                        {{ $siswaKelas->siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Nama Kelas</th>
                                    <td>{{ $siswaKelas->kelas->nama_kelas }}</td>
                                </tr>

                                <tr>
                                    <th>Tingkat</th>
                                    <td>Kelas {{ $siswaKelas->kelas->tingkat }}</td>
                                </tr>

                                <tr>
                                    <th>Wali Kelas</th>
                                    <td>
                                        {{ $siswaKelas->kelas->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tahun Ajaran</th>
                                    <td>
                                        {{ $siswaKelas->kelas->tahunAjaran->nama_tahun_ajaran }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Semester Aktif Tahun Ajaran</th>
                                    <td>
                                        {{ $siswaKelas->kelas->tahunAjaran->semester_aktif }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Tahun Ajaran</th>
                                    <td>

                                        @if ($siswaKelas->kelas->tahunAjaran->status)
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
                                    <th>Tanggal Penempatan</th>
                                    <td>
                                        {{ $siswaKelas->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>
                                        {{ $siswaKelas->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.siswa_kelas.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            @if ($siswaKelas->kelas->tahunAjaran->status)
                                <a href="{{ route('admin.siswa_kelas.edit', $siswaKelas->id) }}" class="btn btn-warning">

                                    <i class="bi bi-pencil-square"></i>
                                    Edit Penempatan

                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Riwayat Kelas -->
        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Riwayat Kelas Siswa
                    </h5>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-hover">

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Kelas</th>
                                    <th>Tingkat</th>
                                    <th>Wali Kelas</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($riwayatKelas as $riwayat)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $riwayat->kelas->nama_kelas }}
                                        </td>

                                        <td>
                                            {{ $riwayat->kelas->tingkat }}
                                        </td>

                                        <td>
                                            {{ $riwayat->kelas->waliKelas?->nama_guru ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $riwayat->kelas->tahunAjaran->nama_tahun_ajaran }}
                                        </td>

                                        <td>

                                            @if ($riwayat->kelas->tahunAjaran->status)
                                                <span class="badge bg-success">
                                                    Tahun Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Riwayat
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center">

                                            Belum ada riwayat kelas.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
