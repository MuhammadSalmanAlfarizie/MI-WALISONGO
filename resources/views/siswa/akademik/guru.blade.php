@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Guru Pengajar')

@section('content')

    <div class="page-heading">
        <h3>Guru Pengajar</h3>
        <p class="text-subtitle text-muted">
            Daftar guru yang mengajar di kelas Anda.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-body">

                <div class="d-flex align-items-center gap-3">

                    <div class="stats-icon blue">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>

                    <div>

                        <h6 class="text-muted">
                            Total Guru Pengajar
                        </h6>

                        <h4 class="mb-0">
                            {{ $guru->count() }} Guru
                        </h4>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            @forelse($guru as $item)

                <div class="col-lg-4 col-md-6">

                    <div class="card">

                        <div class="card-body text-center">

                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Guru" class="rounded-circle"
                                    style="width:100px;height:100px;object-fit:cover;">
                            @else
                                <i class="bi bi-person-circle text-primary" style="font-size:90px;"></i>
                            @endif

                            <h5 class="mt-3">
                                {{ $item->nama_guru }}
                            </h5>

                            <p class="text-muted">Guru Pengajar</p>

                            <hr>

                            <h6>Mata Pelajaran</h6>

                            @php
                                $mapelGuru = $jadwal
                                    ->where('guru_id', $item->id)
                                    ->pluck('mataPelajaran.nama_mapel')
                                    ->filter()
                                    ->unique();
                            @endphp

                            <div class="d-flex flex-wrap justify-content-center gap-2">

                                @foreach ($mapelGuru as $mapel)
                                    <span class="badge bg-light-primary">
                                        {{ $mapel }}
                                    </span>
                                @endforeach

                            </div>

                            @if ($kelas?->wali_kelas_id == $item->id)
                                <div class="mt-3">

                                    <span class="badge bg-success">
                                        Wali Kelas
                                    </span>

                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card">

                        <div class="card-body text-center py-5">

                            <i class="bi bi-person-badge text-muted" style="font-size:70px;"></i>

                            <h5 class="mt-3">
                                Guru Pengajar Belum Tersedia
                            </h5>

                            <p class="text-muted">
                                Daftar guru akan muncul
                                berdasarkan jadwal kelas.
                            </p>

                        </div>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

@endsection
