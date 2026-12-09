@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Pengumuman')

@section('content')

    <div class="page-heading">
        <h3>Pengumuman</h3>
        <p class="text-subtitle text-muted">
            Kelola informasi dan pengumuman MI Walisongo.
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

            @foreach ([['Total Pengumuman', $totalPengumuman, 'purple', 'bi-megaphone-fill'], ['Dipublikasikan', $totalPublished, 'green', 'bi-check-circle-fill'], ['Draft', $totalDraft, 'blue', 'bi-file-earmark-text-fill']] as $stat)
                <div class="col-md-4 col-sm-6">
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
                            Daftar Pengumuman
                        </h5>

                        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">

                            <i class="bi bi-plus-lg"></i>
                            Tambah Pengumuman

                        </a>

                    </div>

                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-5">

                                <input type="text" name="search" class="form-control" value="{{ $search }}"
                                    placeholder="Cari judul atau isi pengumuman...">

                            </div>

                            <div class="col-md-3">

                                <select name="status" class="form-select">

                                    <option value="">
                                        Semua Status
                                    </option>

                                    <option value="published" @selected($status === 'published')>
                                        Dipublikasikan
                                    </option>

                                    <option value="draft" @selected($status === 'draft')>
                                        Draft
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-4">

                                <button type="submit" class="btn btn-primary">

                                    <i class="bi bi-search"></i>
                                    Cari

                                </button>

                                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </form>

                    <!-- Tabel Pengumuman -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>

                                <tr>
                                    <th>No</th>
                                    <th>Pengumuman</th>
                                    <th>Pembuat</th>
                                    <th>Status</th>
                                    <th>Tanggal Publikasi</th>
                                    <th>Aksi</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($pengumuman as $item)
                                    <tr>

                                        <td>
                                            {{ $pengumuman->firstItem() + $loop->index }}
                                        </td>

                                        <td>

                                            <strong>
                                                {{ $item->judul }}
                                            </strong>

                                            <div class="small text-muted">
                                                {{ \Illuminate\Support\Str::limit($item->isi, 90) }}
                                            </div>

                                        </td>

                                        <td>
                                            {{ $item->user?->name ?? '-' }}
                                        </td>

                                        <td>

                                            @if ($item->status === 'published')
                                                <span class="badge bg-success">
                                                    Dipublikasikan
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    Draft
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            {{ $item->published_at?->format('d-m-Y H:i') ?? 'Belum dipublikasikan' }}

                                        </td>

                                        <td>

                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.pengumuman.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <a href="{{ route('admin.pengumuman.edit', $item->id) }}"
                                                    class="btn btn-warning btn-sm" title="Edit">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <form method="POST"
                                                    action="{{ route('admin.pengumuman.destroy', $item->id) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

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
                                        <td colspan="6" class="text-center py-4">

                                            <i class="bi bi-megaphone text-muted" style="font-size: 36px;"></i>

                                            <p class="text-muted mt-2 mb-0">
                                                Belum ada data pengumuman.
                                            </p>

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">
                        {{ $pengumuman->links('pagination::bootstrap-5') }}
                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
