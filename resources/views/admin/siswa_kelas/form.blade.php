@php
    $isEdit = isset($siswaKelas);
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

@if ($isEdit && !$siswaKelas->kelas->tahunAjaran->status)
    <div class="alert alert-warning">

        Penempatan ini merupakan riwayat tahun ajaran
        nonaktif dan tidak dapat diubah.

    </div>
@endif

<div class="row">

    <!-- Tahun Ajaran -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label>Tahun Ajaran</label>

            <input type="text" class="form-control"
                value="{{ $isEdit ? $siswaKelas->kelas->tahunAjaran->nama_tahun_ajaran : $tahunAktif?->nama_tahun_ajaran ?? 'Belum tersedia' }}"
                readonly>

            <small class="text-muted">
                Tahun ajaran mengikuti kelas yang dipilih.
            </small>

        </div>

    </div>

    <!-- Semester -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label>Semester Aktif</label>

            <input type="text" class="form-control"
                value="{{ $isEdit ? $siswaKelas->kelas->tahunAjaran->semester_aktif : $tahunAktif?->semester_aktif ?? '-' }}"
                readonly>

        </div>

    </div>

    <!-- Pilih Siswa -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="siswa_id">

                Pilih Siswa
                <span class="text-danger">*</span>

            </label>

            @if ($isEdit)

                <input type="hidden" name="siswa_id" value="{{ $siswaKelas->siswa_id }}">

                <input type="text" class="form-control"
                    value="{{ $siswaKelas->siswa->nis }} - {{ $siswaKelas->siswa->nama_siswa }}" readonly>

                <small class="text-muted">
                    Identitas siswa tidak dapat diganti.
                </small>
            @else
                <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror"
                    required>

                    <option value="">
                        -- Pilih Siswa --
                    </option>

                    @foreach ($daftarSiswa as $siswa)
                        <option value="{{ $siswa->id }}" @selected(old('siswa_id') == $siswa->id)>

                            {{ $siswa->nis }} - {{ $siswa->nama_siswa }}

                        </option>
                    @endforeach

                </select>

            @endif

            @error('siswa_id')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <!-- Pilih Kelas -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="kelas_id">

                Pilih Kelas
                <span class="text-danger">*</span>

            </label>

            <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>

                <option value="">
                    -- Pilih Kelas --
                </option>

                @foreach ($daftarKelas as $kelas)
                    <option value="{{ $kelas->id }}" @selected(old('kelas_id', $siswaKelas->kelas_id ?? '') == $kelas->id)>

                        {{ $kelas->nama_kelas }}
                        - Tingkat {{ $kelas->tingkat }}

                    </option>
                @endforeach

            </select>

            @error('kelas_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            @if ($daftarKelas->isEmpty())
                <small class="text-danger">

                    Belum ada kelas yang tersedia.

                    <a href="{{ route('admin.kelas.create') }}">
                        Tambahkan kelas
                    </a>

                </small>
            @endif

        </div>

    </div>

</div>

<div class="alert alert-light-info mt-3">

    <i class="bi bi-info-circle"></i>

    <strong>Ketentuan Penempatan Siswa:</strong>

    <ul class="mb-0 mt-2">

        <li>
            Hanya siswa berstatus aktif yang dapat ditempatkan.
        </li>

        <li>
            Satu siswa hanya dapat menempati satu kelas
            dalam satu tahun ajaran.
        </li>

        <li>
            Gunakan fitur edit untuk memindahkan siswa
            ke kelas lain pada tahun ajaran yang sama.
        </li>

        <li>
            Buat penempatan baru ketika memasuki tahun ajaran baru.
        </li>

        <li>
            Riwayat kelas tahun ajaran nonaktif tetap tersimpan.
        </li>

    </ul>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.siswa_kelas.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary" @disabled(
        !$tahunAktif ||
            $daftarKelas->isEmpty() ||
            $daftarSiswa->isEmpty() ||
            ($isEdit && !$siswaKelas->kelas->tahunAjaran->status))>

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
