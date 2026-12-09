@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Jadwal Pelajaran')

@section('content')

    <div class="page-heading">
        <h3>Jadwal Pelajaran</h3>
        <p class="text-subtitle text-muted">
            Kelola jadwal pembelajaran MI Walisongo.
        </p>
    </div>

    <div class="page-content">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (!$tahunAktif)
            <div class="alert alert-warning">
                Belum ada tahun ajaran aktif.
                <a href="{{ route('admin.tahun_ajaran.index') }}" class="alert-link">
                    Kelola Tahun Ajaran
                </a>
            </div>
        @endif

        <!-- Statistik -->
        <div class="row">

            @foreach ([['Total Jadwal', $totalJadwal, 'purple', 'bi-calendar-week-fill'], ['Kelas Terjadwal', $kelasTerjadwal, 'green', 'bi-door-open-fill'], ['Mapel Terjadwal', $mapelTerjadwal, 'blue', 'bi-book-fill'], ['Semester Aktif', $tahunAktif?->semester_aktif ?? '-', 'red', 'bi-calendar-event-fill']] as $stat)
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body px-3 py-4">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="stats-icon {{ $stat[2] }}">
                                        <i class="bi {{ $stat[3] }}"></i>
                                    </div>
                                </div>
                                <div class="col">
                                    <h6 class="text-muted font-semibold">
                                        {{ $stat[0] }}
                                    </h6>
                                    <h5 class="font-extrabold mb-0">
                                        {{ $stat[1] }}
                                    </h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        <p class="text-muted">
            Statistik tahun ajaran aktif:
            {{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}
            — Semester {{ $tahunAktif?->semester_aktif ?? '-' }}
        </p>

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h5 class="card-title mb-0">
                            Daftar Jadwal Pelajaran
                        </h5>

                        @if ($tahunAktif)
                            <a href="{{ route('admin.jadwal_pelajaran.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                Tambah Jadwal
                            </a>
                        @else
                            <button class="btn btn-primary" disabled>
                                Tambah Jadwal
                            </button>
                        @endif

                    </div>
                </div>

                <div class="card-body">

                    <!-- Pencarian dan Filter -->
                    <form method="GET" action="{{ route('admin.jadwal_pelajaran.index') }}" class="mb-4">

                        <div class="row g-2">

                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" value="{{ $search }}"
                                    placeholder="Cari mapel, guru, atau kelas...">
                            </div>

                            <div class="col-md-4">
                                <select name="kelas_id" class="form-select">
                                    <option value="">Semua Kelas</option>

                                    @foreach ($daftarKelas as $kelas)
                                        <option value="{{ $kelas->id }}" @selected($kelasId == $kelas->id)>
                                            {{ $kelas->nama_kelas }}
                                            ({{ $kelas->tahunAjaran->nama_tahun_ajaran }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select name="hari" class="form-select">
                                    <option value="">Semua Hari</option>

                                    @foreach ($daftarHari as $itemHari)
                                        <option value="{{ $itemHari }}" @selected($hari == $itemHari)>
                                            {{ $itemHari }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select name="tahun_ajaran_id" class="form-select">
                                    <option value="">Semua Tahun Ajaran</option>

                                    @foreach ($daftarTahun as $tahun)
                                        <option value="{{ $tahun->id }}" @selected($tahunId == $tahun->id)>
                                            {{ $tahun->nama_tahun_ajaran }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <select name="semester" class="form-select">
                                    <option value="">Semua Semester</option>
                                    <option value="Ganjil" @selected($semester == 'Ganjil')>
                                        Ganjil
                                    </option>
                                    <option value="Genap" @selected($semester == 'Genap')>
                                        Genap
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Cari
                                </button>

                                <a href="{{ route('admin.jadwal_pelajaran.index') }}" class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>

                        </div>
                    </form>

                    <!-- Tabel Jadwal -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Hari</th>
                                    <th>Jam</th>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Guru</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($jadwal as $item)
                                    <tr>

                                        <td>
                                            {{ $jadwal->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <span class="badge bg-light-primary">
                                                {{ $item->hari }}
                                            </span>
                                        </td>

                                        <td class="text-nowrap">
                                            {{ substr($item->jam_mulai, 0, 5) }}
                                            -
                                            {{ substr($item->jam_selesai, 0, 5) }}
                                        </td>

                                        <td>{{ $item->kelas->nama_kelas }}</td>

                                        <td>
                                            <strong>
                                                {{ $item->mataPelajaran->nama_mapel }}
                                            </strong>
                                            <div class="small text-muted">
                                                {{ $item->mataPelajaran->kode_mapel }}
                                            </div>
                                        </td>

                                        <td>{{ $item->guru->nama_guru }}</td>

                                        <td>{{ $item->semester }}</td>

                                        <td>
                                            {{ $item->kelas->tahunAjaran->nama_tahun_ajaran }}

                                            @if ($item->kelas->tahunAjaran->status)
                                                <div>
                                                    <span class="badge bg-success">
                                                        Aktif
                                                    </span>
                                                </div>
                                            @else
                                                <div>
                                                    <span class="badge bg-secondary">
                                                        Riwayat
                                                    </span>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex gap-1">

                                                <a href="{{ route('admin.jadwal_pelajaran.show', $item->id) }}"
                                                    class="btn btn-info btn-sm" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                @if ($item->kelas->tahunAjaran->status)
                                                    <a href="{{ route('admin.jadwal_pelajaran.edit', $item->id) }}"
                                                        class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <form method="POST"
                                                        action="{{ route('admin.jadwal_pelajaran.destroy', $item->id) }}"
                                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            Belum ada data jadwal pelajaran.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">
                        {{ $jadwal->links('pagination::bootstrap-5') }}
                    </div>

                </div>

            </div>

        </section>

    </div>

@endsection
