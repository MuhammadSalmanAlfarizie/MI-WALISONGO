@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Riwayat Kelas')

@section('content')

    <div class="page-heading">
        <h3>Riwayat Kelas</h3>
        <p class="text-subtitle text-muted">
            Riwayat penempatan kelas selama bersekolah.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-5">

                        <small class="text-muted">Nama Siswa</small>

                        <h5>{{ $siswa->nama_siswa }}</h5>

                    </div>

                    <div class="col-md-3">

                        <small class="text-muted">NIS</small>

                        <h5>{{ $siswa->nis }}</h5>

                    </div>

                    <div class="col-md-4">

                        <small class="text-muted">
                            Total Riwayat Kelas
                        </small>

                        <h5>{{ $riwayatKelas->count() }}</h5>

                    </div>

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-header">
                <h5 class="card-title">Daftar Riwayat Kelas</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Tahun Ajaran</th>
                                <th>Kelas</th>
                                <th>Tingkat</th>
                                <th>Wali Kelas</th>
                                <th>Status Tahun Ajaran</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($riwayatKelas as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->kelas?->tahunAjaran?->nama_tahun_ajaran ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kelas?->nama_kelas ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kelas?->tingkat ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->kelas?->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                    </td>

                                    <td>

                                        @if ($item->kelas?->tahunAjaran?->status)
                                            <span class="badge bg-success">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Tidak Aktif
                                            </span>
                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center py-5 text-muted">

                                        Belum ada riwayat kelas.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
