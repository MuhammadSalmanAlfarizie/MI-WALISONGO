@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Data Guru')

@section('content')

    <div class="page-heading">
        <h3>Data Guru</h3>
        <p class="text-subtitle text-muted">
            Kelola data guru MI Walisongo.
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
                            Daftar Guru
                        </h5>

                        <a href="{{ route('admin.guru.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i>
                            Tambah Guru
                        </a>

                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.guru.index') }}" method="GET" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Cari nama guru atau NIP..." value="{{ $search }}">
                            </div>

                            <div class="col-auto">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                    Cari
                                </button>

                                <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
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
                                    <th>Foto</th>
                                    <th>NIP</th>
                                    <th>Nama Guru</th>
                                    <th>Jenis Kelamin</th>
                                    <th>No. HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($guru as $item)
                                    <tr>

                                        <td>
                                            {{ $guru->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            @if ($item->foto)
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="rounded-circle"
                                                    width="45" height="45" style="object-fit: cover;"
                                                    alt="Foto Guru">
                                            @else
                                                <div class="avatar avatar-md bg-secondary">
                                                    <span class="avatar-content">
                                                        <i class="bi bi-person"></i>
                                                    </span>
                                                </div>
                                            @endif
                                        </td>

                                        <td>{{ $item->nip ?? '-' }}</td>

                                        <td>{{ $item->nama_guru }}</td>

                                        <td>
                                            {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        </td>

                                        <td>{{ $item->no_hp ?? '-' }}</td>

                                        <td>
                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.guru.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="{{ route('admin.guru.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('admin.guru.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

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
                                        <td colspan="7" class="text-center py-4">
                                            Data guru tidak ditemukan.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">
                        {{ $guru->links('pagination::bootstrap-5') }}
                    </div>

                </div>
            </div>
        </section>

    </div>

@endsection
