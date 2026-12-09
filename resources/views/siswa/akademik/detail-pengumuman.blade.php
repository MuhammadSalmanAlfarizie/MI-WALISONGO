@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Detail Pengumuman')

@section('content')

    <div class="page-heading">
        <h3>Detail Pengumuman</h3>
        <p class="text-subtitle text-muted">
            Informasi resmi melalui sistem akademik.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-header">

                <span class="badge bg-primary mb-3">
                    Pengumuman Sekolah
                </span>

                <h3>{{ $pengumuman->judul }}</h3>

                <div class="d-flex flex-wrap gap-3 text-muted">

                    <small>

                        <i class="bi bi-person-circle"></i>

                        {{ $pengumuman->user?->name ?? 'Administrator' }}

                    </small>

                    <small>

                        <i class="bi bi-calendar-event"></i>

                        {{ $pengumuman->published_at?->format('d-m-Y H:i') }}

                    </small>

                </div>

            </div>

            <div class="card-body">

                <hr>

                <div style="white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.8;">{{ $pengumuman->isi }}</div>

                <hr>

                <a href="{{ route('siswa.pengumuman.index') }}" class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

@endsection
