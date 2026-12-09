@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Mata Pelajaran')

@section('content')

    <div class="page-heading">
        <h3>Mata Pelajaran</h3>
        <p class="text-subtitle text-muted">
            Daftar mata pelajaran pada semester aktif.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <small class="text-muted">Kelas</small>

                        <h5>
                            {{ $kelas?->nama_kelas ?? '-' }}
                        </h5>

                    </div>

                    <div class="col-md-4">

                        <small class="text-muted">Semester</small>

                        <h5>
                            {{ $tahunAktif?->semester_aktif ?? '-' }}
                        </h5>

                    </div>

                    <div class="col-md-4">

                        <small class="text-muted">
                            Total Mata Pelajaran
                        </small>

                        <h5>{{ $mataPelajaran->count() }}</h5>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            @forelse($mataPelajaran as $item)
                <div class="col-lg-4 col-md-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="stats-icon purple mb-3">
                                <i class="bi bi-book-fill"></i>
                            </div>

                            <span class="badge bg-light-primary mb-2">
                                {{ $item->kode_mapel }}
                            </span>

                            <h5>{{ $item->nama_mapel }}</h5>

                            <p class="text-muted">

                                {{ $item->keterangan ?? 'Belum ada deskripsi mata pelajaran.' }}

                            </p>

                            <hr>

                            <small class="text-muted">
                                Guru Pengajar
                            </small>

                            @php
                                $daftarGuru = $jadwal
                                    ->where('mata_pelajaran_id', $item->id)
                                    ->pluck('guru.nama_guru')
                                    ->filter()
                                    ->unique();
                            @endphp

                            <p class="mb-2">

                                {{ $daftarGuru->implode(', ') ?: '-' }}

                            </p>

                            <span class="badge bg-success">

                                {{ $jadwal->where('mata_pelajaran_id', $item->id)->count() }}

                                jadwal per minggu

                            </span>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card">

                        <div class="card-body text-center py-5">

                            <i class="bi bi-book text-muted" style="font-size:70px;"></i>

                            <h5 class="mt-3">
                                Mata Pelajaran Belum Tersedia
                            </h5>

                            <p class="text-muted">
                                Mata pelajaran akan muncul
                                setelah jadwal kelas tersedia.
                            </p>

                        </div>

                    </div>

                </div>
            @endforelse

        </div>

    </div>

@endsection
