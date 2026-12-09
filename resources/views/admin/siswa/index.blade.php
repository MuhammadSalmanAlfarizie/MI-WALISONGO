@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Data Siswa')

@section('content')

    <div class="page-heading">
        <h3>Data Siswa</h3>
        <p class="text-subtitle text-muted">
            Kelola data siswa MI Walisongo.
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

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Siswa
                        </h5>

                        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">

                            <i class="bi bi-plus-lg"></i>
                            Tambah Siswa

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form action="{{ route('admin.siswa.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">

                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama, NIS, atau NISN..." value="{{ $search }}">

                            </div>

                            <div class="col-md-3">

                                <select name="status" class="form-select">

                                    <option value="">
                                        Semua Status
                                    </option>

                                    @foreach (['Aktif', 'Lulus', 'Pindah'] as $itemStatus)
                                        <option value="{{ $itemStatus }}" @selected($status === $itemStatus)>

                                            {{ $itemStatus }}

                                        </option>
                                    @endforeach

                                </select>

                            </div>

                            <div class="col-auto">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                                <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- Tabel Data Siswa -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                    <th>Akun</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($siswa as $item)
                                    <tr>

                                        <td>
                                            {{ $siswa->firstItem() + $loop->index }}
                                        </td>

                                        <td>

                                            @if ($item->foto)
                                                <img src="{{ route('admin.siswa.foto', $item->id) }}" width="45"
                                                    height="45" class="rounded-circle" style="object-fit: cover;"
                                                    alt="Foto Siswa">
                                            @else
                                                <div class="avatar avatar-md bg-secondary">
                                                    <span class="avatar-content">
                                                        <i class="bi bi-person"></i>
                                                    </span>
                                                </div>
                                            @endif

                                        </td>

                                        <td>{{ $item->nis }}</td>

                                        <td>{{ $item->nisn ?? '-' }}</td>

                                        <td>{{ $item->nama_siswa }}</td>

                                        <td>
                                            {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>

                                        <td>

                                            @if ($item->status === 'Aktif')
                                                <span class="badge bg-success">
                                                    Aktif
                                                </span>
                                            @elseif($item->status === 'Lulus')
                                                <span class="badge bg-primary">
                                                    Lulus
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    Pindah
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->user)
                                                <span class="badge bg-success">
                                                    Terhubung
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Belum
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.siswa.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <a href="{{ route('admin.siswa.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <form action="{{ route('admin.siswa.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-4">

                                            Data siswa tidak ditemukan.

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">

                        {{ $siswa->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
