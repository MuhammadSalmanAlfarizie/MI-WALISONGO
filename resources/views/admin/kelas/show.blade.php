@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Kelas')

@section('content')

    <div class="page-heading">

        <h3>Detail Kelas</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap kelas MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Ringkasan Kelas -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <div class="mb-3">

                            <i class="bi bi-door-open-fill text-primary" style="font-size: 85px;"></i>

                        </div>

                        <h3>
                            {{ $kelas->nama_kelas }}
                        </h3>

                        <p class="text-muted">

                            Tingkat {{ $kelas->tingkat }}

                        </p>

                        <span class="badge bg-primary">

                            {{ $kelas->tahunAjaran?->nama_tahun_ajaran ?? '-' }}

                        </span>

                    </div>

                </div>

                <!-- Jumlah Siswa -->
                <div class="card">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Jumlah Siswa
                        </h6>

                        <h2 class="text-primary">
                            {{ $kelas->siswa_kelas_count }}
                        </h2>

                        <p class="text-muted mb-0">
                            Siswa terdaftar pada kelas ini.
                        </p>

                    </div>

                </div>

                <!-- Jumlah Jadwal -->
                <div class="card">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Jumlah Jadwal Pelajaran
                        </h6>

                        <h2 class="text-success">
                            {{ $kelas->jadwal_pelajaran_count }}
                        </h2>

                        <p class="text-muted mb-0">
                            Jadwal pelajaran kelas.
                        </p>

                    </div>

                </div>

            </div>

            <!-- Informasi Kelas -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Informasi Kelas
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th width="40%">Nama Kelas</th>
                                    <td>{{ $kelas->nama_kelas }}</td>
                                </tr>

                                <tr>
                                    <th>Tingkat Kelas</th>
                                    <td>Kelas {{ $kelas->tingkat }}</td>
                                </tr>

                                <tr>
                                    <th>Wali Kelas</th>
                                    <td>
                                        {{ $kelas->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>NIP Wali Kelas</th>
                                    <td>
                                        {{ $kelas->waliKelas?->nip ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tahun Ajaran</th>
                                    <td>
                                        {{ $kelas->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Semester</th>
                                    <td>
                                        {{ $kelas->tahunAjaran?->semester_aktif ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Tahun Ajaran</th>

                                    <td>

                                        @if ($kelas->tahunAjaran?->status)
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
                                    <th>Jumlah Siswa</th>
                                    <td>{{ $kelas->siswa_kelas_count }} Siswa</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>
                                        {{ $kelas->created_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>
                                        {{ $kelas->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning">

                                <i class="bi bi-pencil-square"></i>
                                Edit Data

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Daftar Siswa -->
                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title">
                            Daftar Siswa Kelas
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($kelas->siswaKelas as $item)
                                        <tr>

                                            <td>
                                                {{ $loop->iteration }}
                                            </td>

                                            <td>
                                                {{ $item->siswa?->nis ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $item->siswa?->nama_siswa ?? '-' }}
                                            </td>

                                            <td>

                                                @if ($item->siswa?->jenis_kelamin === 'L')
                                                    Laki-laki
                                                @elseif($item->siswa?->jenis_kelamin === 'P')
                                                    Perempuan
                                                @else
                                                    -
                                                @endif

                                            </td>

                                            <td>
                                                {{ $item->siswa?->status ?? '-' }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="text-center py-4">

                                                Belum ada siswa yang ditempatkan
                                                pada kelas ini.

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
