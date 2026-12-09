@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Pengumuman')

@section('content')

    <div class="page-heading">
        <h3>Pengumuman</h3>
        <p class="text-subtitle text-muted">
            Informasi terbaru dari MI Walisongo.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-body">

                <form method="GET" action="{{ route('siswa.pengumuman.index') }}">

                    <div class="row g-2">

                        <div class="col-md-7">

                            <input type="text" name="search" class="form-control" value="{{ $search }}"
                                placeholder="Cari pengumuman...">

                        </div>

                        <div class="col-md-5">

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-search"></i>
                                Cari

                            </button>

                            <a href="{{ route('siswa.pengumuman.index') }}" class="btn btn-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="row">

            @forelse($pengumuman as $item)
                <div class="col-lg-4 col-md-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="stats-icon blue mb-3">
                                <i class="bi bi-megaphone-fill"></i>
                            </div>

                            <small class="text-muted">

                                <i class="bi bi-calendar-event"></i>

                                {{ $item->published_at?->format('d-m-Y H:i') }}

                            </small>

                            <h5 class="mt-3">
                                {{ $item->judul }}
                            </h5>

                            <p class="text-muted" style="overflow-wrap:anywhere;">

                                {{ \Illuminate\Support\Str::limit($item->isi, 150) }}

                            </p>

                            <hr>

                            <small class="text-muted">

                                <i class="bi bi-person"></i>

                                {{ $item->user?->name ?? 'Administrator' }}

                            </small>

                            <div class="mt-3">

                                <a href="{{ route('siswa.pengumuman.show', $item->id) }}"
                                    class="btn btn-outline-primary w-100">

                                    Baca Selengkapnya
                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card">

                        <div class="card-body text-center py-5">

                            <i class="bi bi-megaphone text-muted" style="font-size:70px;"></i>

                            <h5 class="mt-3">
                                Belum Ada Pengumuman
                            </h5>

                            <p class="text-muted">
                                Tidak ada pengumuman yang dapat ditampilkan.
                            </p>

                        </div>

                    </div>

                </div>
            @endforelse

        </div>

        {{ $pengumuman->links('pagination::bootstrap-5') }}

    </div>

@endsection
