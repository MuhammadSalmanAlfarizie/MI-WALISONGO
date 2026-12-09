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

<div class="row">

    <div class="col-md-6">

        <!-- Nama Kelas -->
        <div class="form-group mb-3">

            <label for="nama_kelas">
                Nama Kelas
                <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama_kelas" id="nama_kelas" class="form-control" placeholder="Contoh: 1A"
                maxlength="30" value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" required>

            <small class="text-muted">
                Contoh nama kelas: 1A, 1B, 2A, atau 6B.
            </small>

        </div>

        <!-- Tingkat Kelas -->
        <div class="form-group mb-3">

            <label for="tingkat">
                Tingkat Kelas
                <span class="text-danger">*</span>
            </label>

            <select name="tingkat" id="tingkat" class="form-select" required>

                <option value="">
                    Pilih Tingkat Kelas
                </option>

                @for ($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" @selected((string) old('tingkat', $kelas->tingkat ?? '') === (string) $i)>

                        Kelas {{ $i }}

                    </option>
                @endfor

            </select>

        </div>

    </div>

    <div class="col-md-6">

        <!-- Wali Kelas -->
        <div class="form-group mb-3">

            <label for="wali_kelas_id">
                Wali Kelas
            </label>

            <select name="wali_kelas_id" id="wali_kelas_id" class="form-select">

                <option value="">
                    Belum Ditentukan
                </option>

                @foreach ($guru as $item)
                    <option value="{{ $item->id }}" @selected((string) old('wali_kelas_id', $kelas->wali_kelas_id ?? '') === (string) $item->id)>

                        {{ $item->nama_guru }}

                        @if ($item->nip)
                            - {{ $item->nip }}
                        @endif

                    </option>
                @endforeach

            </select>

            <small class="text-muted">
                Pilih guru yang bertanggung jawab sebagai wali kelas.
            </small>

        </div>

        <!-- Tahun Ajaran -->
        <div class="form-group mb-3">

            <label for="tahun_ajaran_id">
                Tahun Ajaran
                <span class="text-danger">*</span>
            </label>

            <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="form-select" required>

                <option value="">
                    Pilih Tahun Ajaran
                </option>

                @foreach ($daftarTahunAjaran as $tahun)
                    <option value="{{ $tahun->id }}" @selected((string) old('tahun_ajaran_id', $kelas->tahun_ajaran_id ?? ($tahunAktif?->id ?? '')) === (string) $tahun->id)>

                        {{ $tahun->nama_tahun_ajaran }}

                        {{ $tahun->status ? '(Aktif)' : '(Nonaktif)' }}

                    </option>
                @endforeach

            </select>

        </div>

    </div>

</div>

<div class="alert alert-light-info mt-3">

    <i class="bi bi-info-circle"></i>

    Nama kelas yang sama dapat digunakan pada tahun ajaran
    yang berbeda, tetapi tidak boleh duplikat pada tahun
    ajaran yang sama.

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
