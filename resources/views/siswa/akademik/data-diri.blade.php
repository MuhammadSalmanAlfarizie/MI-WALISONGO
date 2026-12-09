@extends('layouts.app', ['sidebar' => 'layouts.sidebar-siswa'])

@section('title', 'Data Diri Siswa')

@section('content')

    <div class="page-heading">
        <h3>Data Diri Siswa</h3>
        <p class="text-subtitle text-muted">
            Informasi biodata siswa MI Walisongo.
        </p>
    </div>

    <div class="page-content">

        <div class="row">

            <div class="col-md-4">

                <div class="card">

                    <div class="card-body text-center py-5">

                        @if ($siswa->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($siswa->foto))
                            <img src="{{ route('siswa.foto') }}" alt="Foto Siswa" class="rounded-circle"
                                style="width:140px;height:140px;object-fit:cover;">
                        @else
                            <i class="bi bi-person-circle text-primary" style="font-size:120px;"></i>
                        @endif

                        <h4 class="mt-3">
                            {{ $siswa->nama_siswa }}
                        </h4>

                        <p class="text-muted">
                            NIS: {{ $siswa->nis }}
                        </p>

                        <span class="badge {{ $siswa->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $siswa->status }}
                        </span>

                        <hr>

                        <p class="mb-1 text-muted">Kelas Saat Ini</p>

                        <h6>
                            {{ $kelas?->nama_kelas ?? 'Belum ditempatkan' }}
                        </h6>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">Biodata Siswa</h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th>NIS</th>
                                    <td>{{ $siswa->nis }}</td>
                                </tr>

                                <tr>
                                    <th>NISN</th>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>{{ $siswa->nama_siswa }}</td>
                                </tr>

                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>
                                        {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tempat Lahir</th>
                                    <td>{{ $siswa->tempat_lahir ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>
                                        {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $siswa->alamat ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Status</th>
                                    <td>{{ $siswa->status }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="card">

                    <div class="card-header">
                        <h5 class="card-title">
                            Informasi Orang Tua/Wali
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table">

                                <tr>
                                    <th>Nama Orang Tua/Wali</th>
                                    <td>{{ $siswa->nama_orang_tua ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor HP</th>
                                    <td>{{ $siswa->no_hp_orang_tua ?? '-' }}</td>
                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="alert alert-light-info">

                    <i class="bi bi-info-circle"></i>

                    Apabila terdapat kesalahan biodata,
                    silakan menghubungi Administrator sekolah.

                </div>

            </div>

        </div>

    </div>

@endsection
