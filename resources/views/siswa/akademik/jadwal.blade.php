@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Jadwal Pelajaran')

@section('content')

    <div class="page-heading">
        <h3>Jadwal Pelajaran</h3>
        <p class="text-subtitle text-muted">
            Jadwal pembelajaran berdasarkan kelas dan semester aktif.
        </p>
    </div>

    <div class="page-content">

        <div class="row">

            @foreach ([['Kelas', $kelas?->nama_kelas ?? '-', 'bi-door-open-fill', 'purple'], ['Tahun Ajaran', $tahunAktif?->nama_tahun_ajaran ?? '-', 'bi-calendar-event', 'blue'], ['Semester', $tahunAktif?->semester_aktif ?? '-', 'bi-book-fill', 'green']] as $stat)
                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body">

                            <div class="d-flex align-items-center gap-3">

                                <div class="stats-icon {{ $stat[3] }}">
                                    <i class="bi {{ $stat[2] }}"></i>
                                </div>

                                <div>

                                    <h6 class="text-muted">
                                        {{ $stat[0] }}
                                    </h6>

                                    <h5 class="mb-0">
                                        {{ $stat[1] }}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

        <div class="card">

            <div class="card-header">
                <h5 class="card-title">Daftar Jadwal Pelajaran</h5>
            </div>

            <div class="card-body">

                <form method="GET" action="{{ route('siswa.jadwal') }}" class="mb-4">

                    <div class="row g-2">

                        <div class="col-md-4">

                            <select name="hari" class="form-select">

                                <option value="">Semua Hari</option>

                                @foreach ($daftarHari as $item)
                                    <option value="{{ $item }}" @selected($hari === $item)>
                                        {{ $item }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-5">

                            <button type="submit" class="btn btn-primary">

                                <i class="bi bi-funnel"></i>
                                Filter

                            </button>

                            <a href="{{ route('siswa.jadwal') }}" class="btn btn-secondary">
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
                                <th>Hari</th>
                                <th>Jam Pelajaran</th>
                                <th>Mata Pelajaran</th>
                                <th>Guru Pengajar</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($jadwal as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="badge bg-light-primary">
                                            {{ $item->hari }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ substr($item->jam_mulai, 0, 5) }}
                                        -
                                        {{ substr($item->jam_selesai, 0, 5) }}
                                    </td>

                                    <td>
                                        {{ $item->mataPelajaran?->nama_mapel ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->guru?->nama_guru ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center py-5 text-muted">

                                        <i class="bi bi-calendar-x" style="font-size:40px;"></i>

                                        <p class="mt-2 mb-0">
                                            Jadwal pelajaran belum tersedia.
                                        </p>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

@endsection
