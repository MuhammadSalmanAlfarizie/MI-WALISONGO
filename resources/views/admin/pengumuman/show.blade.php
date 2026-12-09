@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Detail Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Detail Pengumuman</h3>

        <p class="text-subtitle text-muted">
            Informasi lengkap pengumuman MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <div class="row">

            <!-- Informasi Pengumuman -->
            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center">

                        <i class="bi bi-megaphone-fill text-primary" style="font-size: 80px;"></i>

                        <h5 class="mt-3">
                            Informasi Pengumuman
                        </h5>

                        @if ($pengumuman->status === 'published')
                            <span class="badge bg-success">
                                Dipublikasikan
                            </span>
                        @else
                            <span class="badge bg-warning">
                                Draft
                            </span>
                        @endif

                        <hr>

                        <div class="text-start">

                            <p class="text-muted mb-1">
                                Dibuat Oleh
                            </p>

                            <p class="fw-bold">
                                {{ $pengumuman->user?->name ?? '-' }}
                            </p>

                            <p class="text-muted mb-1">
                                Tanggal Dibuat
                            </p>

                            <p class="fw-bold">
                                {{ $pengumuman->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </p>

                            <p class="text-muted mb-1">
                                Tanggal Publikasi
                            </p>

                            <p class="fw-bold">
                                {{ $pengumuman->published_at?->format('d-m-Y H:i') ?? 'Belum dipublikasikan' }}
                            </p>

                            <p class="text-muted mb-1">
                                Terakhir Diperbarui
                            </p>

                            <p class="fw-bold mb-0">
                                {{ $pengumuman->updated_at?->format('d-m-Y H:i') ?? '-' }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Isi Pengumuman -->
            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h4 class="card-title">
                            {{ $pengumuman->judul }}
                        </h4>

                        <p class="text-muted small mb-0">

                            <i class="bi bi-person"></i>
                            {{ $pengumuman->user?->name ?? '-' }}

                            <span class="mx-2">|</span>

                            <i class="bi bi-calendar-event"></i>

                            {{ $pengumuman->published_at?->format('d-m-Y') ?? 'Draft' }}

                        </p>

                    </div>

                    <div class="card-body">

                        <div style="white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.8;">
                            {{ $pengumuman->isi }}</div>

                        <hr>

                        <div class="d-flex justify-content-end flex-wrap gap-2">

                            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">

                                Kembali

                            </a>

                            <a href="{{ route('admin.pengumuman.edit', $pengumuman->id) }}" class="btn btn-warning">

                                <i class="bi bi-pencil-square"></i>
                                Edit Pengumuman

                            </a>

                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $pengumuman->id) }}"
                                onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">

                                    <i class="bi bi-trash"></i>
                                    Hapus

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
