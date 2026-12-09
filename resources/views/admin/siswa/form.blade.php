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

<!-- Identitas Siswa -->
<h5 class="mb-3">Identitas Siswa</h5>

<div class="row">

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="nis">
                NIS <span class="text-danger">*</span>
            </label>

            <input type="text" name="nis" id="nis" class="form-control" maxlength="30"
                placeholder="Masukkan NIS" value="{{ old('nis', $siswa->nis ?? '') }}" required>

        </div>

        <div class="form-group mb-3">

            <label for="nisn">NISN</label>

            <input type="text" name="nisn" id="nisn" class="form-control" maxlength="30"
                placeholder="Masukkan NISN" value="{{ old('nisn', $siswa->nisn ?? '') }}">

        </div>

        <div class="form-group mb-3">

            <label for="nama_siswa">
                Nama Siswa <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama_siswa" id="nama_siswa" class="form-control" maxlength="150"
                placeholder="Masukkan nama lengkap" value="{{ old('nama_siswa', $siswa->nama_siswa ?? '') }}" required>

        </div>

        <div class="form-group mb-3">

            <label for="jenis_kelamin">
                Jenis Kelamin <span class="text-danger">*</span>
            </label>

            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>

                <option value="">Pilih jenis kelamin</option>

                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'L')>

                    Laki-laki

                </option>

                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'P')>

                    Perempuan

                </option>

            </select>

        </div>

    </div>

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="tempat_lahir">Tempat Lahir</label>

            <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" maxlength="100"
                placeholder="Masukkan tempat lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}">

        </div>

        <div class="form-group mb-3">

            <label for="tanggal_lahir">Tanggal Lahir</label>

            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                max="{{ now()->toDateString() }}"
                value="{{ old('tanggal_lahir', isset($siswa) ? $siswa->tanggal_lahir?->format('Y-m-d') : '') }}">

        </div>

        <div class="form-group mb-3">

            <label for="alamat">Alamat</label>

            <textarea name="alamat" id="alamat" class="form-control" rows="4" placeholder="Masukkan alamat lengkap">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>

        </div>

    </div>

</div>

<hr>

<!-- Informasi Orang Tua -->
<h5 class="mb-3">Informasi Orang Tua / Wali</h5>

<div class="row">

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="nama_orang_tua">
                Nama Orang Tua / Wali
            </label>

            <input type="text" name="nama_orang_tua" id="nama_orang_tua" class="form-control" maxlength="150"
                placeholder="Masukkan nama orang tua" value="{{ old('nama_orang_tua', $siswa->nama_orang_tua ?? '') }}">

        </div>

    </div>

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="no_hp_orang_tua">
                Nomor HP Orang Tua / Wali
            </label>

            <input type="tel" name="no_hp_orang_tua" id="no_hp_orang_tua" class="form-control" maxlength="25"
                placeholder="Masukkan nomor HP" value="{{ old('no_hp_orang_tua', $siswa->no_hp_orang_tua ?? '') }}">

        </div>

    </div>

</div>

<hr>

<!-- Informasi Akademik dan Akun -->
<h5 class="mb-3">Status dan Akun Siswa</h5>

<div class="row">

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="status">
                Status Siswa <span class="text-danger">*</span>
            </label>

            <select name="status" id="status" class="form-select" required>

                @foreach (['Aktif', 'Lulus', 'Pindah'] as $itemStatus)
                    <option value="{{ $itemStatus }}" @selected(old('status', $siswa->status ?? 'Aktif') === $itemStatus)>

                        {{ $itemStatus }}

                    </option>
                @endforeach

            </select>

        </div>

    </div>

    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="user_id">Akun Login Siswa</label>

            <select name="user_id" id="user_id" class="form-select">

                <option value="">
                    Belum terhubung dengan akun
                </option>

                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('user_id', $siswa->user_id ?? '') === (string) $user->id)>

                        {{ $user->name }} - {{ $user->email }}

                    </option>
                @endforeach

            </select>

            <small class="text-muted">
                Hubungkan hanya dengan akun yang identitas
                pemiliknya sudah diverifikasi oleh Admin.
            </small>

        </div>

    </div>

</div>

<hr>

<!-- Foto Siswa -->
<h5 class="mb-3">Foto Siswa</h5>

<div class="form-group mb-3">

    <label for="foto">Upload Foto</label>

    @if (isset($siswa) && $siswa->foto)
        <div class="mb-3">

            <img src="{{ route('admin.siswa.foto', $siswa->id) }}" width="100" height="100" class="rounded"
                style="object-fit: cover;" alt="Foto Siswa">

        </div>
    @endif

    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">

    <small class="text-muted">
        Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
    </small>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
