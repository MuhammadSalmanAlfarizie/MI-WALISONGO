@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Penempatan Siswa')

@section('content')

    <div class="page-heading">

        <h3>Penempatan Siswa</h3>

        <p class="text-subtitle text-muted">
            Kelola penempatan siswa berdasarkan kelas dan tahun ajaran.
        </p>

    </div>

    <div class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (!$tahunAktif)
            <div class="alert alert-warning">

                <i class="bi bi-exclamation-triangle"></i>

                Belum ada tahun ajaran aktif.
                Silakan aktifkan tahun ajaran terlebih dahulu.

                <a href="{{ route('admin.tahun_ajaran.index') }}" class="alert-link">
                    Kelola Tahun Ajaran
                </a>

            </div>
        @endif

        <!-- Statistik -->
        <div class="row">

            <div class="col-md-3 col-sm-6">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">
                                <div class="stats-icon purple">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Siswa Aktif
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $totalSiswa }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-3 col-sm-6">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">
                                <div class="stats-icon green">
                                    <i class="bi bi-person-check-fill"></i>
                                </div>
                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Sudah Ditempatkan
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $tahunAktif ? $siswaDitempatkan : '-' }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-3 col-sm-6">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">
                                <div class="stats-icon red">
                                    <i class="bi bi-person-dash-fill"></i>
                                </div>
                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Belum Ditempatkan
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $tahunAktif ? $siswaBelumDitempatkan : '-' }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-3 col-sm-6">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">
                                <div class="stats-icon blue">
                                    <i class="bi bi-calendar-event-fill"></i>
                                </div>
                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Tahun Ajaran Aktif
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Daftar Penempatan -->
        <section class="section">

            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Penempatan Siswa
                        </h5>

                        @if ($tahunAktif)
                            <a href="{{ route('admin.siswa_kelas.create') }}" class="btn btn-primary">

                                <i class="bi bi-plus-lg"></i>
                                Tempatkan Siswa

                            </a>
                        @else
                            <button class="btn btn-primary" disabled>
                                <i class="bi bi-plus-lg"></i>
                                Tempatkan Siswa
                            </button>
                        @endif

                    </div>

                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('admin.siswa_kelas.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-4">

                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama, NIS, atau NISN..." value="{{ $search }}">

                            </div>

                            <div class="col-md-3">

                                <select name="kelas_id" class="form-select">

                                    <option value="">
                                        Semua Kelas
                                    </option>

                                    @foreach ($daftarKelas as $kelas)
                                        <option value="{{ $kelas->id }}" @selected($kelasId == $kelas->id)>

                                            {{ $kelas->nama_kelas }}
                                            ({{ $kelas->tahunAjaran?->nama_tahun_ajaran }})
                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-3">

                                <select name="tahun_ajaran_id" class="form-select">

                                    <option value="">
                                        Semua Tahun Ajaran
                                    </option>

                                    @foreach ($daftarTahunAjaran as $tahun)
                                        <option value="{{ $tahun->id }}" @selected($tahunAjaranId == $tahun->id)>

                                            {{ $tahun->nama_tahun_ajaran }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="col-auto">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                                <a href="{{ route('admin.siswa_kelas.index') }}" class="btn btn-secondary">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- Tabel -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Wali Kelas</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($penempatan as $item)
                                    <tr>

                                        <td>
                                            {{ $penempatan->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $item->siswa->nis }}
                                        </td>

                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                @if ($item->siswa->foto)
                                                    <img src="{{ route('admin.siswa.foto', $item->siswa->id) }}"
                                                        class="rounded-circle" width="40" height="40"
                                                        style="object-fit: cover;" alt="Foto siswa">
                                                @else
                                                    <div class="rounded-circle bg-light-primary text-primary d-flex justify-content-center align-items-center"
                                                        style="width: 40px; height: 40px;">

                                                        <i class="bi bi-person-fill"></i>

                                                    </div>
                                                @endif

                                                <strong>
                                                    {{ $item->siswa->nama_siswa }}
                                                </strong>

                                            </div>

                                        </td>

                                        <td>

                                            <span class="badge bg-light-primary">
                                                {{ $item->kelas->nama_kelas }}
                                            </span>

                                        </td>

                                        <td>
                                            {{ $item->kelas->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                        </td>

                                        <td>
                                            {{ $item->kelas->tahunAjaran->nama_tahun_ajaran }}
                                        </td>

                                        <td>

                                            @if ($item->kelas->tahunAjaran->status)
                                                <span class="badge bg-success">
                                                    Tahun Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Riwayat
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.siswa_kelas.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                @if ($item->kelas->tahunAjaran->status)
                                                    <a href="{{ route('admin.siswa_kelas.edit', $item->id) }}"
                                                        class="btn btn-warning btn-sm" title="Edit">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </a>

                                                    <form action="{{ route('admin.siswa_kelas.destroy', $item->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus penempatan siswa ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            title="Hapus">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="8" class="text-center py-4">

                                            Belum ada data penempatan siswa.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">

                        {{ $penempatan->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
