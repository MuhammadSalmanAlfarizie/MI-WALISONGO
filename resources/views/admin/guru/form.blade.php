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

        <div class="form-group mb-3">
            <label for="nip">NIP</label>

            <input type="text" id="nip" name="nip" class="form-control" maxlength="30"
                placeholder="Masukkan NIP" value="{{ old('nip', $guru->nip ?? '') }}">
        </div>

        <div class="form-group mb-3">
            <label for="nama_guru">
                Nama Guru <span class="text-danger">*</span>
            </label>

            <input type="text" id="nama_guru" name="nama_guru" class="form-control" maxlength="150"
                placeholder="Masukkan nama lengkap" value="{{ old('nama_guru', $guru->nama_guru ?? '') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="jenis_kelamin">
                Jenis Kelamin <span class="text-danger">*</span>
            </label>

            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>

                <option value="">Pilih jenis kelamin</option>

                <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'L')>
                    Laki-laki
                </option>

                <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === 'P')>
                    Perempuan
                </option>

            </select>
        </div>

        <div class="form-group mb-3">
            <label for="tanggal_lahir">Tanggal Lahir</label>

            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control"
                max="{{ now()->toDateString() }}"
                value="{{ old('tanggal_lahir', isset($guru) ? $guru->tanggal_lahir?->format('Y-m-d') : '') }}">
        </div>

    </div>

    <div class="col-md-6">

        <div class="form-group mb-3">
            <label for="no_hp">Nomor HP</label>

            <input type="tel" id="no_hp" name="no_hp" class="form-control" maxlength="25"
                placeholder="Masukkan nomor HP" value="{{ old('no_hp', $guru->no_hp ?? '') }}">
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>

            <input type="email" id="email" name="email" class="form-control" maxlength="255"
                placeholder="Masukkan email" value="{{ old('email', $guru->email ?? '') }}">
        </div>

        <div class="form-group mb-3">
            <label for="alamat">Alamat</label>

            <textarea name="alamat" id="alamat" class="form-control" rows="4" placeholder="Masukkan alamat lengkap">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
        </div>

    </div>

    <div class="col-12">

        <div class="form-group mb-3">

            <label for="foto">Foto Guru</label>

            @if (isset($guru) && $guru->foto)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $guru->foto) }}" class="rounded" width="100" height="100"
                        style="object-fit: cover;" alt="Foto Guru">
                </div>
            @endif

            <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">

            <small class="text-muted">
                Format JPG, JPEG, PNG, atau WebP.
                Maksimal 2 MB.
            </small>

        </div>

    </div>

</div>

<div class="d-flex justify-content-end gap-2 mt-3">

    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
        Kembali
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i>
        Simpan Data
    </button>

</div>
