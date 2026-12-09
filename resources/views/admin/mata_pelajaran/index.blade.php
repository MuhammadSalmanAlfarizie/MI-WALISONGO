@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Mata Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Mata Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Kelola data mata pelajaran MI Walisongo.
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

        <!-- Statistik -->
        <div class="row">

            <!-- Total Mata Pelajaran -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">

                                <div class="stats-icon purple">
                                    <i class="bi bi-book-fill"></i>
                                </div>

                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Total Mata Pelajaran
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $totalMapel }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Mata Pelajaran Terjadwal -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">

                                <div class="stats-icon green">
                                    <i class="bi bi-calendar-check-fill"></i>
                                </div>

                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Sudah Terjadwal
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $mapelTerjadwal }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Belum Terjadwal -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body px-3 py-4">

                        <div class="row align-items-center">

                            <div class="col-auto">

                                <div class="stats-icon blue">
                                    <i class="bi bi-calendar-x-fill"></i>
                                </div>

                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Belum Terjadwal
                                </h6>

                                <h5 class="font-extrabold mb-0">
                                    {{ $mapelBelumTerjadwal }}
                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Daftar Mata Pelajaran -->
        <section class="section">

            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Mata Pelajaran
                        </h5>

                        <a href="{{ route('admin.mata_pelajaran.create') }}" class="btn btn-primary">

                            <i class="bi bi-plus-lg"></i>
                            Tambah Mata Pelajaran

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Pencarian -->
                    <form action="{{ route('admin.mata_pelajaran.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-6">

                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari kode atau nama mata pelajaran..." value="{{ $search }}">

                            </div>

                            <div class="col-auto">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                                <a href="{{ route('admin.mata_pelajaran.index') }}" class="btn btn-secondary">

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
                                    <th>Kode Mapel</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah Jadwal</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($mataPelajaran as $item)
                                    <tr>

                                        <td>
                                            {{ $mataPelajaran->firstItem() + $loop->index }}
                                        </td>

                                        <td>

                                            <span class="badge bg-light-primary">
                                                {{ $item->kode_mapel }}
                                            </span>

                                        </td>

                                        <td>
                                            <strong>{{ $item->nama_mapel }}</strong>
                                        </td>

                                        <td>
                                            {{ \Illuminate\Support\Str::limit($item->keterangan ?? '-', 60) }}
                                        </td>

                                        <td>

                                            @if ($item->jadwal_pelajaran_count > 0)
                                                <span class="badge bg-success">
                                                    {{ $item->jadwal_pelajaran_count }} Jadwal
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Belum Terjadwal
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.mata_pelajaran.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <a href="{{ route('admin.mata_pelajaran.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <form action="{{ route('admin.mata_pelajaran.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"
                                                        @disabled($item->jadwal_pelajaran_count > 0)>

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center py-4">

                                            Data mata pelajaran tidak ditemukan.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">

                        {{ $mataPelajaran->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
