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

    <!-- Kode Mata Pelajaran -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="kode_mapel">

                Kode Mata Pelajaran
                <span class="text-danger">*</span>

            </label>

            <input type="text" name="kode_mapel" id="kode_mapel"
                class="form-control @error('kode_mapel') is-invalid @enderror" placeholder="Contoh: MTK" maxlength="30"
                value="{{ old('kode_mapel', $mataPelajaran->kode_mapel ?? '') }}" required>

            @error('kode_mapel')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <small class="text-muted">
                Kode mata pelajaran harus unik.
            </small>

        </div>

    </div>

    <!-- Nama Mata Pelajaran -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="nama_mapel">

                Nama Mata Pelajaran
                <span class="text-danger">*</span>

            </label>

            <input type="text" name="nama_mapel" id="nama_mapel"
                class="form-control @error('nama_mapel') is-invalid @enderror" placeholder="Contoh: Matematika"
                maxlength="150" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel ?? '') }}" required>

            @error('nama_mapel')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <!-- Keterangan -->
    <div class="col-12">

        <div class="form-group mb-3">

            <label for="keterangan">
                Keterangan
            </label>

            <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                rows="5" maxlength="5000" placeholder="Masukkan keterangan mata pelajaran...">{{ old('keterangan', $mataPelajaran->keterangan ?? '') }}</textarea>

            @error('keterangan')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <small class="text-muted">
                Keterangan bersifat opsional.
            </small>

        </div>

    </div>

</div>

<div class="alert alert-light-info mt-3">

    <i class="bi bi-info-circle"></i>

    Kode mata pelajaran tidak boleh sama dengan kode
    mata pelajaran lain. Data ini nantinya digunakan
    dalam penyusunan jadwal pelajaran.

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.mata_pelajaran.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
