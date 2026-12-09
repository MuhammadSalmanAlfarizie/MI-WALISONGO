
@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Data Kelas')

@section('content')

<div class="page-heading">
    <h3>Data Kelas</h3>

    <p class="text-subtitle text-muted">
        Kelola data kelas dan wali kelas MI Walisongo.
    </p>
</div>

<div class="page-content">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(!$tahunAktif)
        <div class="alert alert-warning">
            Belum ada tahun ajaran aktif.

            <a href="{{ route('admin.tahun_ajaran.index') }}">
                Atur Tahun Ajaran
            </a>
        </div>
    @endif

    <!-- Statistik Tahun Ajaran Aktif -->
    <div class="row">

        <!-- Total Kelas -->
        <div class="col-6 col-lg-3 col-md-6">

            <div class="card">
                <div class="card-body px-3 py-4">

                    <div class="row align-items-center">

                        <div class="col-auto">
                            <div class="stats-icon purple">
                                <i class="bi bi-door-open-fill"></i>
                            </div>
                        </div>

                        <div class="col">
                            <h6 class="text-muted font-semibold">
                                Total Kelas Aktif
                            </h6>

                            <h5 class="font-extrabold mb-0">
                                {{ $totalKelas }}
                            </h5>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <!-- Total Siswa -->
        <div class="col-6 col-lg-3 col-md-6">

            <div class="card">
                <div class="card-body px-3 py-4">

                    <div class="row align-items-center">

                        <div class="col-auto">
                            <div class="stats-icon green">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>

                        <div class="col">
                            <h6 class="text-muted font-semibold">
                                Penempatan Siswa
                            </h6>

                            <h5 class="font-extrabold mb-0">
                                {{ $totalSiswa }}
                            </h5>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <!-- Tingkat Kelas -->
        <div class="col-6 col-lg-3 col-md-6">

            <div class="card">
                <div class="card-body px-3 py-4">

                    <div class="row align-items-center">

                        <div class="col-auto">
                            <div class="stats-icon blue">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                        </div>

                        <div class="col">
                            <h6 class="text-muted font-semibold">
                                Tingkat Kelas
                            </h6>

                            <h5 class="font-extrabold mb-0">
                                {{ $totalTingkat }}
                            </h5>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <!-- Tahun Ajaran -->
        <div class="col-6 col-lg-3 col-md-6">

            <div class="card">
                <div class="card-body px-3 py-4">

                    <div class="row align-items-center">

                        <div class="col-auto">
                            <div class="stats-icon red">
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

    <!-- Daftar Kelas -->
    <section class="section">

        <div class="card">

            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h5 class="card-title mb-0">
                        Daftar Kelas
                    </h5>

                    <a href="{{ route('admin.kelas.create') }}"
                       class="btn btn-primary">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Kelas

                    </a>

                </div>

            </div>

            <div class="card-body">

                <!-- Pencarian dan Filter -->
                <form action="{{ route('admin.kelas.index') }}"
                      method="GET"
                      class="mb-4">

                    <div class="row g-2">

                        <div class="col-md-4">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Cari kelas atau wali kelas..."
                                   value="{{ $search }}">

                        </div>

                        <div class="col-md-2">

                            <select name="tingkat"
                                    class="form-select">

                                <option value="">
                                    Semua Tingkat
                                </option>

                                @for($i = 1; $i <= 6; $i++)

                                    <option value="{{ $i }}"
                                        @selected((string) $tingkat === (string) $i)>

                                        Kelas {{ $i }}

                                    </option>

                                @endfor

                            </select>

                        </div>

                        <div class="col-md-3">

                            <select name="tahun_ajaran_id"
                                    class="form-select">

                                <option value="">
                                    Semua Tahun Ajaran
                                </option>

                                @foreach($daftarTahunAjaran as $tahun)

                                    <option value="{{ $tahun->id }}"
                                        @selected((string) $tahunAjaranId === (string) $tahun->id)>

                                        {{ $tahun->nama_tahun_ajaran }}

                                        {{ $tahun->status ? '(Aktif)' : '' }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-auto">

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-search"></i>
                                Cari

                            </button>

                            <a href="{{ route('admin.kelas.index') }}"
                               class="btn btn-secondary">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

                <!-- Tabel Data Kelas -->
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Wali Kelas</th>
                                <th>Tahun Ajaran</th>
                                <th>Jumlah Siswa</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($kelas as $item)

                                <tr>

                                    <td>
                                        {{ $kelas->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>{{ $item->nama_kelas }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-light-primary">
                                            Kelas {{ $item->tingkat }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                                    </td>

                                    <td>

                                        {{ $item->tahunAjaran?->nama_tahun_ajaran ?? '-' }}

                                        @if($item->tahunAjaran?->status)
                                            <span class="badge bg-success">
                                                Aktif
                                            </span>
                                        @endif

                                    </td>

                                    <td>
                                        {{ $item->siswa_kelas_count }} Siswa
                                    </td>

                                    <td>

                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.kelas.show', $item->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Detail">

                                                <i class="bi bi-eye"></i>

                                            </a>

                                            <a href="{{ route('admin.kelas.edit', $item->id) }}"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">

                                                <i class="bi bi-pencil-square"></i>

                                            </a>

                                            <form action="{{ route('admin.kelas.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Hapus">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="text-center py-4">

                                        Data kelas tidak ditemukan.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">
                    {{ $kelas->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </section>

</div>

@endsection
