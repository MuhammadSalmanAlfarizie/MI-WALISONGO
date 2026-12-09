@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Profil Sekolah')

@section('content')

    <div class="page-heading">
        <h3>Profil Sekolah</h3>
        <p class="text-subtitle text-muted">
            Informasi MI Walisongo.
        </p>
    </div>

    <div class="page-content">

        <div class="card bg-primary">

            <div class="card-body text-center text-white py-5">

                <i class="bi bi-building" style="font-size:80px;"></i>

                <h2 class="text-white mt-3">
                    MI Walisongo
                </h2>

                <p class="mb-0">
                    Sistem Informasi Akademik Berbasis Web
                </p>

            </div>

        </div>

        <div class="row">

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">
                            Tentang Sistem Akademik
                        </h5>
                    </div>

                    <div class="card-body">

                        <p style="line-height:1.8;">

                            Sistem Informasi Akademik MI Walisongo
                            merupakan aplikasi berbasis web yang
                            dirancang untuk membantu pengelolaan
                            informasi akademik sekolah.

                            Melalui sistem ini, siswa dapat memperoleh
                            informasi mengenai biodata, kelas,
                            jadwal pelajaran, mata pelajaran,
                            guru pengajar, riwayat kelas,
                            dan pengumuman sekolah.

                        </p>

                        <p style="line-height:1.8;">

                            Sistem menyediakan dua hak akses,
                            yaitu Administrator dan Siswa,
                            dengan fungsi yang disesuaikan
                            berdasarkan kebutuhan masing-masing pengguna.

                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">Identitas Sekolah</h5>
                    </div>

                    <div class="card-body">

                        <small class="text-muted">Nama Sekolah</small>
                        <h6>MI Walisongo</h6>

                        <hr>

                        <small class="text-muted">Jenjang Pendidikan</small>
                        <h6>Madrasah Ibtidaiyah</h6>

                        <hr>

                        <small class="text-muted">NPSN</small>
                        <p>Belum tersedia</p>

                        <small class="text-muted">Alamat</small>
                        <p>Belum tersedia</p>

                    </div>

                </div>

            </div>

        </div>

        <div class="row">

            @foreach ([['Informasi Akademik', 'bi-book-fill', 'Akses informasi akademik siswa secara terpusat.'], ['Jadwal Pembelajaran', 'bi-calendar-week-fill', 'Menampilkan jadwal berdasarkan kelas dan semester.'], ['Informasi Sekolah', 'bi-megaphone-fill', 'Menyampaikan pengumuman kepada siswa.']] as $item)
                <div class="col-md-4">

                    <div class="card">

                        <div class="card-body">

                            <div class="stats-icon blue mb-3">
                                <i class="bi {{ $item[1] }}"></i>
                            </div>

                            <h5>{{ $item[0] }}</h5>

                            <p class="text-muted mb-0">
                                {{ $item[2] }}
                            </p>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

    </div>

@endsection
