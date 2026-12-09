@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Kelas Saya')

@section('content')

    <div class="page-heading">
        <h3>Kelas Saya</h3>
        <p class="text-subtitle text-muted">
            Informasi kelas pada tahun ajaran aktif.
        </p>
    </div>

    <div class="page-content">

        @if ($kelas)

            <div class="row">

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body text-center py-5">

                            <i class="bi bi-door-open-fill text-primary" style="font-size:90px;"></i>

                            <h4 class="mt-3">
                                {{ $kelas->nama_kelas }}
                            </h4>

                            <p class="text-muted">
                                Tingkat {{ $kelas->tingkat }}
                            </p>

                            <span class="badge bg-success">
                                Kelas Tahun Ajaran Aktif
                            </span>

                        </div>

                    </div>

                </div>

                <div class="col-md-8">

                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title">Informasi Kelas</h5>
                        </div>

                        <div class="card-body">

                            <table class="table">

                                <tr>
                                    <th>Nama Kelas</th>
                                    <td>{{ $kelas->nama_kelas }}</td>
                                </tr>

                                <tr>
                                    <th>Tingkat</th>
                                    <td>{{ $kelas->tingkat }}</td>
                                </tr>

                                <tr>
                                    <th>Tahun Ajaran</th>
                                    <td>
                                        {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Semester</th>
                                    <td>
                                        {{ $tahunAktif?->semester_aktif ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Jumlah Siswa Terdaftar</th>
                                    <td>
                                        {{ $kelas->siswaKelas()->count() }}
                                        siswa
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>

                    <div class="card">

                        <div class="card-header">
                            <h5 class="card-title">Wali Kelas</h5>
                        </div>

                        <div class="card-body">

                            @if ($kelas->waliKelas)

                                <div class="d-flex align-items-center gap-3">

                                    @if ($kelas->waliKelas->foto)
                                        <img src="{{ asset('storage/' . $kelas->waliKelas->foto) }}" alt="Foto Wali Kelas"
                                            class="rounded-circle" style="width:75px;height:75px;object-fit:cover;">
                                    @else
                                        <i class="bi bi-person-circle text-primary" style="font-size:65px;"></i>
                                    @endif

                                    <div>

                                        <h5 class="mb-1">
                                            {{ $kelas->waliKelas->nama_guru }}
                                        </h5>

                                        <p class="text-muted mb-0">
                                            Wali {{ $kelas->nama_kelas }}
                                        </p>

                                    </div>

                                </div>
                            @else
                                <div class="alert alert-warning mb-0">
                                    Wali kelas belum ditentukan.
                                </div>

                            @endif

                        </div>

                    </div>

                    <a href="{{ route('siswa.jadwal') }}" class="btn btn-primary">

                        <i class="bi bi-calendar-week"></i>
                        Lihat Jadwal Pelajaran

                    </a>

                </div>

            </div>
        @else
            <div class="card">

                <div class="card-body text-center py-5">

                    <i class="bi bi-door-closed text-muted" style="font-size:70px;"></i>

                    <h4 class="mt-3">
                        Belum Memiliki Kelas Aktif
                    </h4>

                    <p class="text-muted">
                        Penempatan kelas belum tersedia
                        pada tahun ajaran aktif.
                        Silakan hubungi Administrator.
                    </p>

                </div>

            </div>

        @endif

    </div>

@endsection
