@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Dashboard Admin')

@section('content')

    <div class="page-heading">
        <h3>Dashboard Admin</h3>
        <p class="text-subtitle text-muted">
            Sistem Informasi Akademik MI Walisongo
        </p>
    </div>

    <div class="page-content">

        {{-- Sambutan Admin --}}
        <div class="card bg-primary">
            <div class="card-body text-white py-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="text-white">
                            Selamat Datang, {{ auth()->user()->name }}!
                        </h3>
                        <p>
                            Kelola informasi akademik MI Walisongo
                            secara terpusat.
                        </p>
                        <small>
                            <i class="bi bi-calendar-event"></i>
                            {{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}
                        </small>
                    </div>

                    <i class="bi bi-mortarboard-fill d-none d-md-block" style="font-size:80px;"></i>
                </div>
            </div>
        </div>

        @if (!$tahunAktif)
            <div class="alert alert-warning">
                Belum ada tahun ajaran aktif.
                <a href="{{ route('admin.tahun_ajaran.index') }}">
                    Kelola Tahun Ajaran
                </a>
            </div>
        @endif

        {{-- Statistik Utama --}}
        <div class="row">

            @foreach ([['Total Siswa', $totalSiswa, 'bi-people-fill', 'purple', 'admin.siswa.index'], ['Total Guru', $totalGuru, 'bi-person-badge-fill', 'blue', 'admin.guru.index'], ['Kelas Aktif', $totalKelas, 'bi-door-open-fill', 'green', 'admin.kelas.index'], ['Mata Pelajaran', $totalMapel, 'bi-book-fill', 'red', 'admin.mata_pelajaran.index']] as $item)
                <div class="col-6 col-lg-3">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row">

                                <div class="col-12 col-md-4">
                                    <div class="stats-icon {{ $item[3] }} mb-2">
                                        <i class="bi {{ $item[2] }}"></i>
                                    </div>
                                </div>

                                <div class="col-12 col-md-8">
                                    <h6 class="text-muted font-semibold">
                                        {{ $item[0] }}
                                    </h6>
                                    <h4 class="font-extrabold mb-0">
                                        {{ $item[1] }}
                                    </h4>
                                </div>

                            </div>

                            <a href="{{ route($item[4]) }}" class="small d-block mt-3">
                                Lihat Data
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- Grafik Siswa --}}
        <div class="row">

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Jumlah Siswa Berdasarkan Tingkat</h4>
                        <small class="text-muted">
                            Tahun Ajaran
                            {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}
                        </small>
                    </div>

                    <div class="card-body">
                        <div id="chart-siswa"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Status Siswa</h4>
                    </div>

                    <div class="card-body">
                        @if ($totalSiswa > 0)
                            <div id="chart-status-siswa"></div>
                        @else
                            <p class="text-center text-muted py-5">
                                Belum ada data siswa.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        {{-- Tahun Ajaran dan Penempatan --}}
        <div class="row">

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Informasi Tahun Ajaran</h4>
                    </div>

                    <div class="card-body">

                        @if ($tahunAktif)
                            <span class="badge bg-success mb-3">
                                Aktif
                            </span>

                            <h3>{{ $tahunAktif->nama_tahun_ajaran }}</h3>

                            <table class="table">
                                <tr>
                                    <th>Semester</th>
                                    <td>{{ $tahunAktif->semester_aktif }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Mulai</th>
                                    <td>
                                        {{ $tahunAktif->tanggal_mulai?->format('d-m-Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Selesai</th>
                                    <td>
                                        {{ $tahunAktif->tanggal_selesai?->format('d-m-Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Jumlah Kelas</th>
                                    <td>{{ $totalKelas }}</td>
                                </tr>
                                <tr>
                                    <th>Jadwal Semester Aktif</th>
                                    <td>{{ $totalJadwal }}</td>
                                </tr>
                            </table>
                        @else
                            <p>Belum ada tahun ajaran aktif.</p>
                        @endif

                        <a href="{{ route('admin.tahun_ajaran.index') }}" class="btn btn-outline-primary">
                            Kelola Tahun Ajaran
                        </a>

                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Penempatan Siswa</h4>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">
                            <span>Progress Penempatan</span>
                            <strong>{{ $persentasePenempatan }}%</strong>
                        </div>

                        <div class="progress mb-4" style="height:12px;">
                            <div class="progress-bar bg-success" role="progressbar"
                                style="width:{{ $persentasePenempatan }}%;" aria-valuenow="{{ $persentasePenempatan }}"
                                aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>

                        <table class="table">
                            <tr>
                                <th>Total Siswa Aktif</th>
                                <td>{{ $totalSiswaAktif }}</td>
                            </tr>
                            <tr>
                                <th>Sudah Ditempatkan</th>
                                <td class="text-success">
                                    {{ $siswaDitempatkan }}
                                </td>
                            </tr>
                            <tr>
                                <th>Belum Ditempatkan</th>
                                <td class="text-warning">
                                    {{ $siswaBelumDitempatkan }}
                                </td>
                            </tr>
                        </table>

                        <a href="{{ route('admin.siswa_kelas.index') }}" class="btn btn-outline-primary">
                            Kelola Penempatan
                        </a>

                    </div>
                </div>
            </div>

        </div>

        {{-- Statistik Akun dan Pengumuman --}}
        <div class="row">

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Manajemen Akun</h4>
                    </div>

                    <div class="card-body">

                        <table class="table">
                            <tr>
                                <th>Total Akun</th>
                                <td>{{ $totalAkun }}</td>
                            </tr>
                            <tr>
                                <th>Akun Siswa</th>
                                <td>{{ $totalAkunSiswa }}</td>
                            </tr>
                            <tr>
                                <th>Belum Terhubung</th>
                                <td class="text-warning">
                                    {{ $akunBelumTerhubung }}
                                </td>
                            </tr>
                        </table>

                        @if ($akunBelumTerhubung > 0)
                            <div class="alert alert-light-warning">
                                Terdapat akun siswa yang perlu diverifikasi.
                            </div>
                        @endif

                        <a href="{{ route('admin.akun.index') }}" class="btn btn-outline-primary">
                            Kelola Akun
                        </a>

                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Statistik Pengumuman</h4>
                    </div>

                    <div class="card-body">

                        <table class="table">
                            <tr>
                                <th>Total Pengumuman</th>
                                <td>{{ $totalPengumuman }}</td>
                            </tr>
                            <tr>
                                <th>Dipublikasikan</th>
                                <td class="text-success">
                                    {{ $pengumumanPublished }}
                                </td>
                            </tr>
                            <tr>
                                <th>Draft</th>
                                <td class="text-warning">
                                    {{ $pengumumanDraft }}
                                </td>
                            </tr>
                        </table>

                        <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline-primary">
                            Kelola Pengumuman
                        </a>

                    </div>
                </div>
            </div>

        </div>

        {{-- Data Siswa Terbaru --}}
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Data Siswa Terbaru</h4>

                <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Jenis Kelamin</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($siswaTerbaru as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            @if ($item->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($item->foto))
                                                <img src="{{ route('admin.siswa.foto', $item->id) }}"
                                                    class="rounded-circle" alt="Foto Siswa"
                                                    style="width:40px;height:40px;object-fit:cover;">
                                            @else
                                                <i class="bi bi-person-circle text-primary" style="font-size:35px;"></i>
                                            @endif

                                            {{ $item->nama_siswa }}

                                        </div>
                                    </td>

                                    <td>{{ $item->nis }}</td>

                                    <td>
                                        {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>

                                    <td>
                                        <span
                                            class="badge {{ $item->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.siswa.show', $item->id) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada data siswa.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

        {{-- Pengumuman Terbaru --}}
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Pengumuman Terbaru</h4>

                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Pembuat</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pengumumanTerbaru as $item)
                                <tr>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ $item->user?->name ?? '-' }}</td>

                                    <td>
                                        <span
                                            class="badge {{ $item->status === 'published' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $item->status === 'published' ? 'Dipublikasikan' : 'Draft' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->created_at?->format('d-m-Y') ?? '-' }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.pengumuman.show', $item->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada pengumuman.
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const getTheme = () => {
                return document.documentElement
                    .getAttribute('data-bs-theme') === 'dark' ?
                    'dark' :
                    'light';
            };

            const siswaChart = new ApexCharts(
                document.querySelector('#chart-siswa'), {
                    series: [{
                        name: 'Jumlah Siswa',
                        data: @json($dataTingkat)
                    }],

                    chart: {
                        type: 'bar',
                        height: 330,
                        background: 'transparent',
                        toolbar: {
                            show: false
                        }
                    },

                    theme: {
                        mode: getTheme()
                    },

                    colors: ['#435ebe'],

                    plotOptions: {
                        bar: {
                            borderRadius: 5,
                            columnWidth: '45%'
                        }
                    },

                    dataLabels: {
                        enabled: false
                    },

                    xaxis: {
                        categories: @json($labelTingkat)
                    },

                    yaxis: {
                        min: 0,
                        decimalsInFloat: 0,
                        forceNiceScale: true
                    }
                }
            );

            siswaChart.render();

            const statusElement = document.querySelector(
                '#chart-status-siswa'
            );

            let statusChart = null;

            if (statusElement) {

                statusChart = new ApexCharts(statusElement, {

                    series: @json($statusSiswa),

                    labels: [
                        'Aktif',
                        'Lulus',
                        'Pindah'
                    ],

                    chart: {
                        type: 'donut',
                        height: 330,
                        background: 'transparent'
                    },

                    theme: {
                        mode: getTheme()
                    },

                    colors: [
                        '#57caeb',
                        '#5ddab4',
                        '#ff7976'
                    ],

                    legend: {
                        position: 'bottom'
                    },

                    stroke: {
                        width: 0
                    }
                });

                statusChart.render();
            }

            const observer = new MutationObserver(function() {

                const options = {
                    theme: {
                        mode: getTheme()
                    }
                };

                siswaChart.updateOptions(options);

                if (statusChart) {
                    statusChart.updateOptions(options);
                }
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme']
            });

        });
    </script>
@endpush
