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

        <!-- Nama Tahun Ajaran -->
        <div class="form-group mb-3">

            <label for="nama_tahun_ajaran">

                Tahun Ajaran
                <span class="text-danger">*</span>

            </label>

            <input type="text" name="nama_tahun_ajaran" id="nama_tahun_ajaran" class="form-control" maxlength="20"
                placeholder="Contoh: 2026/2027"
                value="{{ old('nama_tahun_ajaran', $tahunAjaran->nama_tahun_ajaran ?? '') }}" required>

            <small class="text-muted">
                Gunakan format YYYY/YYYY.
            </small>

        </div>

        <!-- Tanggal Mulai -->
        <div class="form-group mb-3">

            <label for="tanggal_mulai">

                Tanggal Mulai
                <span class="text-danger">*</span>

            </label>

            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                value="{{ old('tanggal_mulai', isset($tahunAjaran) ? $tahunAjaran->tanggal_mulai->format('Y-m-d') : '') }}"
                required>

        </div>

        <!-- Tanggal Selesai -->
        <div class="form-group mb-3">

            <label for="tanggal_selesai">

                Tanggal Selesai
                <span class="text-danger">*</span>

            </label>

            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                value="{{ old('tanggal_selesai', isset($tahunAjaran) ? $tahunAjaran->tanggal_selesai->format('Y-m-d') : '') }}"
                required>

        </div>

    </div>

    <div class="col-md-6">

        <!-- Semester Aktif -->
        <div class="form-group mb-3">

            <label for="semester_aktif">

                Semester Aktif
                <span class="text-danger">*</span>

            </label>

            <select name="semester_aktif" id="semester_aktif" class="form-select" required>

                <option value="Ganjil" @selected(old('semester_aktif', $tahunAjaran->semester_aktif ?? 'Ganjil') === 'Ganjil')>

                    Ganjil

                </option>

                <option value="Genap" @selected(old('semester_aktif', $tahunAjaran->semester_aktif ?? 'Ganjil') === 'Genap')>

                    Genap

                </option>

            </select>

        </div>

        <!-- Status -->
        <div class="form-group mb-3">

            <label for="status">

                Status Tahun Ajaran
                <span class="text-danger">*</span>

            </label>

            <select name="status" id="status" class="form-select" required>

                <option value="0" @selected((string) old('status', (int) ($tahunAjaran->status ?? false)) === '0')>

                    Nonaktif

                </option>

                <option value="1" @selected((string) old('status', (int) ($tahunAjaran->status ?? false)) === '1')>

                    Aktif

                </option>

            </select>

        </div>

        <div class="alert alert-light-info">

            <i class="bi bi-info-circle"></i>

            Apabila tahun ajaran ini diaktifkan,
            tahun ajaran sebelumnya akan otomatis
            menjadi nonaktif.

        </div>

    </div>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.tahun_ajaran.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
