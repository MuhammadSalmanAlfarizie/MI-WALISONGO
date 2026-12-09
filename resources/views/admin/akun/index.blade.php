@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Manajemen Akun')

@section('content')

    <div class="page-heading">
        <h3>Manajemen Akun</h3>
        <p class="text-subtitle text-muted">
            Kelola akun pengguna MI Walisongo.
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

        <div class="row">

            @foreach ([['Total Akun', $totalAkun, 'purple', 'bi-people-fill'], ['Administrator', $totalAdmin, 'blue', 'bi-shield-check'], ['Akun Siswa', $totalSiswa, 'green', 'bi-person-fill'], ['Belum Terhubung', $belumTerhubung, 'red', 'bi-person-x-fill']] as $stat)
                <div class="col-xl-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row align-items-center">

                                <div class="col-auto">
                                    <div class="stats-icon {{ $stat[2] }}">
                                        <i class="bi {{ $stat[3] }}"></i>
                                    </div>
                                </div>

                                <div class="col">
                                    <h6 class="text-muted font-semibold">
                                        {{ $stat[0] }}
                                    </h6>

                                    <h5 class="font-extrabold mb-0">
                                        {{ $stat[1] }}
                                    </h5>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Akun Pengguna
                        </h5>

                        <a href="{{ route('admin.akun.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Akun
                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <form method="GET" action="{{ route('admin.akun.index') }}" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control" value="{{ $search }}"
                                    placeholder="Cari nama atau email...">
                            </div>

                            <div class="col-md-3">

                                <select name="role" class="form-select">

                                    <option value="">Semua Role</option>

                                    <option value="admin" @selected($role === 'admin')>
                                        Administrator
                                    </option>

                                    <option value="siswa" @selected($role === 'siswa')>
                                        Siswa
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-4">

                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                    Cari
                                </button>

                                <a href="{{ route('admin.akun.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pengguna</th>
                                    <th>Role</th>
                                    <th>Data Siswa</th>
                                    <th>Status Hubungan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($akun as $item)

                                    <tr>

                                        <td>
                                            {{ $akun->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                            <div class="small text-muted">
                                                {{ $item->email }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge {{ $item->role === 'admin' ? 'bg-primary' : 'bg-info' }}">
                                                {{ ucfirst($item->role) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $item->siswa?->nama_siswa ?? '-' }}

                                            @if ($item->siswa)
                                                <div class="small text-muted">
                                                    NIS: {{ $item->siswa->nis }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>

                                            @if ($item->role === 'admin')
                                                <span class="badge bg-secondary">
                                                    Administrator
                                                </span>
                                            @elseif($item->siswa)
                                                <span class="badge bg-success">
                                                    Terhubung
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    Belum Terhubung
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.akun.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                @if ($item->role === 'siswa')
                                                    <a href="{{ route('admin.akun.edit', $item->id) }}"
                                                        class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    @if (!$item->siswa)
                                                        <form method="POST"
                                                            action="{{ route('admin.akun.destroy', $item->id) }}"
                                                            onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                title="Hapus">
                                                                <i class="bi bi-trash"></i>
                                                            </button>

                                                        </form>
                                                    @endif
                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Tidak ada akun pengguna.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{ $akun->links('pagination::bootstrap-5') }}

                </div>

            </div>

        </section>

    </div>

@endsection
