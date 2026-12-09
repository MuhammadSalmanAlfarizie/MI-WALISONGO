@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Dashboard Siswa')

@section('content')

    <div class="page-heading">
        <h3>Dashboard Siswa</h3>
        <p class="text-subtitle text-muted">
            Sistem Informasi Akademik MI Walisongo
        </p>
    </div>

    <div class="page-content">

        {{-- Sambutan Siswa --}}

        <div class="card bg-primary">

            <div class="card-body text-white py-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <h3 class="text-white">
                            Selamat Datang, {{ $siswa?->nama_siswa ?? $user->name }}!
                        </h3>

                        <p class="mb-3">
                            Selamat datang di Sistem Informasi Akademik
                            MI Walisongo.
                        </p>

                        <div class="d-flex flex-wrap gap-3">

                            <small>
                                <i class="bi bi-calendar-event"></i>
                                {{ $tanggalHariIni }}
                            </small>

                            <small>
                                <i class="bi bi-book-fill"></i>
                                {{ $tahunAktif?->nama_tahun_ajaran ?? 'Belum ada tahun ajaran aktif' }}
                            </small>

                            @if ($tahunAktif)
                                <small>
                                    Semester {{ $tahunAktif->semester_aktif }}
                                </small>
                            @endif

                        </div>

                    </div>

                    <i class="bi bi-mortarboard-fill d-none d-md-block" style="font-size:85px;opacity:.8;"></i>

                </div>

            </div>

        </div>

        {{-- Pemberitahuan Status Akun --}}

        @if (!$siswa)
            <div class="alert alert-light-warning">

                <h5>
                    <i class="bi bi-exclamation-triangle"></i>
                    Akun Belum Terhubung
                </h5>

                <p class="mb-2">
                    Akun Anda belum terhubung dengan data siswa.
                    Silakan menghubungi Administrator sekolah
                    untuk melakukan verifikasi.
                </p>

                <a href="{{ route('siswa.data_diri') }}" class="btn btn-sm btn-warning">
                    Lihat Informasi Akun
                </a>

            </div>
        @elseif(!$tahunAktif)
            <div class="alert alert-light-warning">

                <i class="bi bi-info-circle"></i>

                Belum terdapat tahun ajaran aktif.
                Informasi akademik akan tersedia setelah
                Administrator mengaktifkan tahun ajaran.

            </div>
        @elseif(!$kelas)
            <div class="alert alert-light-warning">

                <i class="bi bi-info-circle"></i>

                Anda belum ditempatkan pada kelas
                di tahun ajaran aktif.
                Silakan menghubungi Administrator.

            </div>
        @endif

        {{-- Statistik Akademik --}}

        <div class="row">

            @foreach ([['Kelas Saya', $kelas?->nama_kelas ?? '-', 'bi-door-open-fill', 'purple', 'siswa.kelas'], ['Mata Pelajaran', $totalMapel, 'bi-book-fill', 'blue', 'siswa.mata_pelajaran'], ['Guru Pengajar', $totalGuru, 'bi-person-badge-fill', 'green', 'siswa.guru'], ['Jadwal Mingguan', $totalJadwal, 'bi-calendar-week-fill', 'red', 'siswa.jadwal']] as $item)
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

                                    <h5 class="font-extrabold mb-0">
                                        {{ $item[1] }}
                                    </h5>

                                </div>

                            </div>

                            <a href="{{ route($item[4]) }}" class="small d-block mt-3">

                                Lihat Detail
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

        {{-- Profil Siswa dan Informasi Akademik --}}

        <div class="row">

            <div class="col-lg-4">

                <div class="card">

                    <div class="card-body text-center py-4">

                        @if ($siswa && $siswa->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($siswa->foto))
                            <img src="{{ route('siswa.foto') }}" alt="Foto Siswa" class="rounded-circle"
                                style="width:110px;height:110px;object-fit:cover;">
                        @elseif($user->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($user->foto))
                            <img src="{{ route('profile.foto') }}" alt="Foto Profil" class="rounded-circle"
                                style="width:110px;height:110px;object-fit:cover;">
                        @else
                            <i class="bi bi-person-circle text-primary" style="font-size:100px;"></i>
                        @endif

                        <h5 class="mt-3 mb-1">

                            {{ $siswa?->nama_siswa ?? $user->name }}

                        </h5>

                        <p class="text-muted">

                            NIS: {{ $siswa?->nis ?? 'Belum tersedia' }}

                        </p>

                        @if ($siswa)
                            <span class="badge {{ $siswa->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">

                                {{ $siswa->status }}

                            </span>
                        @else
                            <span class="badge bg-warning">
                                Belum Terhubung
                            </span>
                        @endif

                        <hr>

                        <div class="text-start">

                            <small class="text-muted">
                                Kelas
                            </small>

                            <h6>
                                {{ $kelas?->nama_kelas ?? 'Belum ditempatkan' }}
                            </h6>

                            <small class="text-muted">
                                Wali Kelas
                            </small>

                            <h6>
                                {{ $kelas?->waliKelas?->nama_guru ?? 'Belum ditentukan' }}
                            </h6>

                            <small class="text-muted">
                                Tahun Ajaran
                            </small>

                            <h6>
                                {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}
                            </h6>

                            <small class="text-muted">
                                Semester
                            </small>

                            <h6>
                                {{ $tahunAktif?->semester_aktif ?? '-' }}
                            </h6>

                        </div>

                        <hr>

                        <a href="{{ route('siswa.data_diri') }}" class="btn btn-primary w-100 mb-2">

                            <i class="bi bi-person-vcard"></i>
                            Lihat Data Diri

                        </a>

                        <a href="{{ route('profile.index') }}" class="btn btn-outline-primary w-100">

                            <i class="bi bi-person-gear"></i>
                            Pengaturan Profil

                        </a>

                    </div>

                </div>

            </div>

            {{-- Jadwal Hari Ini --}}

            <div class="col-lg-8">

                <div class="card">

                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">

                        <div>

                            <h4 class="mb-1">
                                Jadwal Hari Ini
                            </h4>

                            <small class="text-muted">
                                {{ $tanggalHariIni }}
                            </small>

                        </div>

                        <span class="badge bg-light-primary">

                            {{ $jadwalHariIni->count() }} Pelajaran

                        </span>

                    </div>

                    <div class="card-body">

                        @forelse($jadwalHariIni as $item)
                            <div class="d-flex align-items-center gap-3 border rounded p-3 mb-3">

                                <div class="stats-icon purple">

                                    <i class="bi bi-book-fill"></i>

                                </div>

                                <div class="flex-grow-1">

                                    <h6 class="mb-1">

                                        {{ $item->mataPelajaran?->nama_mapel ?? '-' }}

                                    </h6>

                                    <small class="text-muted">

                                        <i class="bi bi-person"></i>

                                        {{ $item->guru?->nama_guru ?? '-' }}

                                    </small>

                                </div>

                                <div class="text-end">

                                    <span class="badge bg-light-primary">

                                        {{ substr($item->jam_mulai, 0, 5) }}

                                        -

                                        {{ substr($item->jam_selesai, 0, 5) }}

                                    </span>

                                </div>

                            </div>

                        @empty

                            <div class="text-center py-5">

                                <i class="bi bi-calendar-check text-muted" style="font-size:65px;"></i>

                                <h5 class="mt-3">
                                    Tidak Ada Jadwal Hari Ini
                                </h5>

                                <p class="text-muted mb-0">

                                    @if (!$kelas)
                                        Jadwal akan tersedia setelah
                                        penempatan kelas selesai.
                                    @else
                                        Tidak ada jadwal pelajaran
                                        yang terdaftar untuk hari ini.
                                    @endif

                                </p>

                            </div>
                        @endforelse

                        <a href="{{ route('siswa.jadwal') }}" class="btn btn-outline-primary w-100">

                            <i class="bi bi-calendar-week"></i>
                            Lihat Seluruh Jadwal

                        </a>

                    </div>

                </div>

                {{-- Ringkasan Tahun Ajaran --}}

                <div class="card">

                    <div class="card-header">

                        <h4>Informasi Akademik</h4>

                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Tahun Ajaran Aktif
                                </small>

                                <h5 class="mt-1">

                                    {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}

                                </h5>

                            </div>

                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Semester Aktif
                                </small>

                                <h5 class="mt-1">

                                    {{ $tahunAktif?->semester_aktif ?? '-' }}

                                </h5>

                            </div>

                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Tanggal Mulai
                                </small>

                                <h6 class="mt-1">

                                    {{ $tahunAktif?->tanggal_mulai?->format('d-m-Y') ?? '-' }}

                                </h6>

                            </div>

                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Tanggal Selesai
                                </small>

                                <h6 class="mt-1">

                                    {{ $tahunAktif?->tanggal_selesai?->format('d-m-Y') ?? '-' }}

                                </h6>

                            </div>

                        </div>

                        @if ($tahunAktif)
                            <span class="badge bg-success">
                                Tahun Ajaran Aktif
                            </span>
                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Ringkasan Jadwal Mingguan --}}

        <div class="card">

            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">

                <h4 class="mb-0">
                    Ringkasan Jadwal Mingguan
                </h4>

                <a href="{{ route('siswa.jadwal') }}" class="btn btn-sm btn-outline-primary">

                    Lihat Semua

                </a>

            </div>

            <div class="card-body">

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

                            @forelse($jadwalMingguan as $item)
                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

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

                                    <td colspan="5" class="text-center text-muted py-5">

                                        Belum ada jadwal pelajaran tersedia.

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

            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>

                    <h4 class="mb-1">
                        Pengumuman Terbaru
                    </h4>

                    <small class="text-muted">

                        {{ $totalPengumuman }} pengumuman tersedia

                    </small>

                </div>

                <a href="{{ route('siswa.pengumuman.index') }}" class="btn btn-sm btn-outline-primary">

                    Lihat Semua

                </a>

            </div>

            <div class="card-body">

                <div class="row">

                    @forelse($pengumumanTerbaru as $item)
                        <div class="col-lg-4 col-md-6 mb-3">

                            <div class="border rounded p-3 h-100">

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

                                    {{ \Illuminate\Support\Str::limit($item->isi, 120) }}

                                </p>

                                <hr>

                                <small class="text-muted">

                                    {{ $item->user?->name ?? 'Administrator' }}

                                </small>

                                <a href="{{ route('siswa.pengumuman.show', $item->id) }}"
                                    class="btn btn-outline-primary w-100 mt-3">

                                    Baca Selengkapnya

                                </a>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="text-center py-5">

                                <i class="bi bi-megaphone text-muted" style="font-size:65px;"></i>

                                <h5 class="mt-3">
                                    Belum Ada Pengumuman
                                </h5>

                                <p class="text-muted mb-0">
                                    Pengumuman terbaru akan ditampilkan
                                    pada halaman ini.
                                </p>

                            </div>

                        </div>
                    @endforelse

                </div>

            </div>

        </div>

        {{-- Menu Akses Cepat --}}

        <div class="card">

            <div class="card-header">

                <h4>Akses Cepat</h4>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    @foreach ([['Data Diri', 'bi-person-vcard-fill', 'siswa.data_diri'], ['Kelas Saya', 'bi-door-open-fill', 'siswa.kelas'], ['Jadwal Pelajaran', 'bi-calendar-week-fill', 'siswa.jadwal'], ['Mata Pelajaran', 'bi-book-fill', 'siswa.mata_pelajaran'], ['Guru Pengajar', 'bi-person-badge-fill', 'siswa.guru'], ['Riwayat Kelas', 'bi-clock-history', 'siswa.riwayat_kelas'], ['Pengumuman', 'bi-megaphone-fill', 'siswa.pengumuman.index'], ['Profil Sekolah', 'bi-building', 'siswa.profil_sekolah']] as $menu)
                        <div class="col-6 col-md-3">

                            <a href="{{ route($menu[2]) }}" class="d-block text-center border rounded p-3 h-100">

                                <i class="bi {{ $menu[1] }} text-primary" style="font-size:32px;"></i>

                                <h6 class="mt-2 mb-0">

                                    {{ $menu[0] }}

                                </h6>

                            </a>

                        </div>
                    @endforeach

                </div>

            </div>

        </div>

    </div>

@endsection
