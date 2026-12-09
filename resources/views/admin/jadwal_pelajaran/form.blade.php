@php
    $isEdit = isset($jadwalPelajaran);
@endphp

@if ($errors->any())

    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan.</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

@endif

@if (!$tahunAktif)
    <div class="alert alert-warning">
        Belum ada tahun ajaran aktif.
        Silakan aktifkan tahun ajaran terlebih dahulu.
    </div>
@endif

<div class="row">

    <!-- Tahun Ajaran -->
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label>Tahun Ajaran</label>

            <input type="text" class="form-control" value="{{ $tahunAktif?->nama_tahun_ajaran ?? '-' }}" readonly>

            <small class="text-muted">
                Mengikuti tahun ajaran aktif.
            </small>
        </div>
    </div>

    <!-- Semester -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="semester">
                Semester <span class="text-danger">*</span>
            </label>

            <select name="semester" id="semester" class="form-select" required>

                @foreach (['Ganjil', 'Genap'] as $itemSemester)
                    <option value="{{ $itemSemester }}" @selected(old('semester', $jadwalPelajaran->semester ?? $tahunAktif?->semester_aktif) == $itemSemester)>
                        {{ $itemSemester }}
                    </option>
                @endforeach

            </select>
        </div>
    </div>

    <!-- Kelas -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="kelas_id">
                Kelas <span class="text-danger">*</span>
            </label>

            <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>

                <option value="">-- Pilih Kelas --</option>

                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas->id }}" @selected(old('kelas_id', $jadwalPelajaran->kelas_id ?? '') == $kelas->id)>
                        {{ $kelas->nama_kelas }} - Tingkat {{ $kelas->tingkat }}
                    </option>
                @endforeach

            </select>

            @error('kelas_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($daftarKelas->isEmpty())
                <small class="text-danger">
                    Belum ada kelas.
                    <a href="{{ route('admin.kelas.create') }}">
                        Tambahkan kelas
                    </a>
                </small>
            @endif

        </div>
    </div>

    <!-- Mata Pelajaran -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="mata_pelajaran_id">
                Mata Pelajaran <span class="text-danger">*</span>
            </label>

            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select" required>

                <option value="">-- Pilih Mata Pelajaran --</option>

                @foreach ($daftarMapel as $mapel)
                    <option value="{{ $mapel->id }}" @selected(old('mata_pelajaran_id', $jadwalPelajaran->mata_pelajaran_id ?? '') == $mapel->id)>
                        {{ $mapel->kode_mapel }} - {{ $mapel->nama_mapel }}
                    </option>
                @endforeach

            </select>

            @if ($daftarMapel->isEmpty())
                <small class="text-danger">
                    <a href="{{ route('admin.mata_pelajaran.create') }}">
                        Tambahkan mata pelajaran terlebih dahulu.
                    </a>
                </small>
            @endif

        </div>
    </div>

    <!-- Guru -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="guru_id">
                Guru Pengajar <span class="text-danger">*</span>
            </label>

            <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>

                <option value="">-- Pilih Guru --</option>

                @foreach ($daftarGuru as $guru)
                    <option value="{{ $guru->id }}" @selected(old('guru_id', $jadwalPelajaran->guru_id ?? '') == $guru->id)>
                        {{ $guru->nama_guru }}
                    </option>
                @endforeach

            </select>

            @error('guru_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($daftarGuru->isEmpty())
                <small class="text-danger">
                    <a href="{{ route('admin.guru.create') }}">
                        Tambahkan guru terlebih dahulu.
                    </a>
                </small>
            @endif

        </div>
    </div>

    <!-- Hari -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="hari">
                Hari <span class="text-danger">*</span>
            </label>

            <select name="hari" id="hari" class="form-select" required>

                <option value="">-- Pilih Hari --</option>

                @foreach ($daftarHari as $hari)
                    <option value="{{ $hari }}" @selected(old('hari', $jadwalPelajaran->hari ?? '') == $hari)>
                        {{ $hari }}
                    </option>
                @endforeach

            </select>
        </div>
    </div>

    <!-- Jam Mulai -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="jam_mulai">
                Jam Mulai <span class="text-danger">*</span>
            </label>

            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                value="{{ old('jam_mulai', substr($jadwalPelajaran->jam_mulai ?? '', 0, 5)) }}" required>

        </div>
    </div>

    <!-- Jam Selesai -->
    <div class="col-md-6">
        <div class="form-group mb-3">

            <label for="jam_selesai">
                Jam Selesai <span class="text-danger">*</span>
            </label>

            <input type="time" name="jam_selesai" id="jam_selesai"
                class="form-control @error('jam_selesai') is-invalid @enderror"
                value="{{ old('jam_selesai', substr($jadwalPelajaran->jam_selesai ?? '', 0, 5)) }}" required>

            @error('jam_selesai')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

        </div>
    </div>

</div>

<div class="alert alert-light-info mt-3">

    <strong>
        <i class="bi bi-info-circle"></i>
        Ketentuan Jadwal Pelajaran
    </strong>

    <ul class="mb-0 mt-2">
        <li>Jadwal dibuat untuk kelas pada tahun ajaran aktif.</li>
        <li>Jam selesai harus setelah jam mulai.</li>
        <li>Guru tidak boleh mengajar dua kelas pada waktu yang sama.</li>
        <li>Kelas tidak boleh memiliki dua jadwal pada waktu yang sama.</li>
        <li>Riwayat jadwal tahun ajaran nonaktif tetap tersimpan.</li>
    </ul>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.jadwal_pelajaran.index') }}" class="btn btn-secondary">
        Kembali
    </a>

    <button type="submit" class="btn btn-primary" @disabled(!$tahunAktif || $daftarKelas->isEmpty() || $daftarGuru->isEmpty() || $daftarMapel->isEmpty())>
        <i class="bi bi-save"></i>
        Simpan Data
    </button>

</div>
