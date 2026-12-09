@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tahun Ajaran')

@section('content')

    <div class="page-heading">

        <h3>Tahun Ajaran</h3>

        <p class="text-subtitle text-muted">
            Kelola tahun ajaran dan semester MI Walisongo.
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

        <!-- Informasi Tahun Ajaran Aktif -->
        <div class="row">

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body px-4 py-4">

                        <div class="row">

                            <div class="col-auto">

                                <div class="stats-icon purple">

                                    <i class="bi bi-calendar-event"></i>

                                </div>

                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Tahun Ajaran Aktif
                                </h6>

                                <h4 class="font-extrabold mb-0">
                                    {{ $tahunAktif?->nama_tahun_ajaran ?? 'Belum tersedia' }}
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body px-4 py-4">

                        <div class="row">

                            <div class="col-auto">

                                <div class="stats-icon green">

                                    <i class="bi bi-book"></i>

                                </div>

                            </div>

                            <div class="col">

                                <h6 class="text-muted font-semibold">
                                    Semester Aktif
                                </h6>

                                <h4 class="font-extrabold mb-0">
                                    {{ $tahunAktif?->semester_aktif ?? 'Belum tersedia' }}
                                </h4>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Daftar Tahun Ajaran -->
        <section class="section">

            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Tahun Ajaran
                        </h5>

                        <a href="{{ route('admin.tahun_ajaran.create') }}" class="btn btn-primary">

                            <i class="bi bi-plus-lg"></i>
                            Tambah Tahun Ajaran

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('admin.tahun_ajaran.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">

                                <input type="text" name="search" class="form-control" placeholder="Cari tahun ajaran..."
                                    value="{{ $search }}">

                            </div>

                            <div class="col-md-3">

                                <select name="status" class="form-select">

                                    <option value="">
                                        Semua Status
                                    </option>

                                    <option value="1" @selected($status === '1')>
                                        Aktif
                                    </option>

                                    <option value="0" @selected($status === '0')>
                                        Nonaktif
                                    </option>

                                </select>

                            </div>

                            <div class="col-auto">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                                <a href="{{ route('admin.tahun_ajaran.index') }}" class="btn btn-secondary">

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
                                    <th>Tahun Ajaran</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($tahunAjaran as $item)
                                    <tr>

                                        <td>
                                            {{ $tahunAjaran->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $item->nama_tahun_ajaran }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $item->tanggal_mulai->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $item->tanggal_selesai->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $item->semester_aktif }}
                                        </td>

                                        <td>

                                            @if ($item->status)
                                                <span class="badge bg-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Nonaktif
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.tahun_ajaran.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <a href="{{ route('admin.tahun_ajaran.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                @if (!$item->status)
                                                    <form action="{{ route('admin.tahun_ajaran.destroy', $item->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus tahun ajaran ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>
                                                @else
                                                    <button class="btn btn-danger btn-sm" disabled
                                                        title="Tahun ajaran aktif tidak dapat dihapus">

                                                        <i class="bi bi-trash"></i>

                                                    </button>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="text-center py-4">

                                            Data tahun ajaran tidak ditemukan.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">

                        {{ $tahunAjaran->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
