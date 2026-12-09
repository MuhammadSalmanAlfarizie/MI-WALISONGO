@php
    $isEdit = isset($akun);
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

<div class="row">

    <div class="col-md-6 mb-3">

        <label for="name">
            Nama Pengguna <span class="text-danger">*</span>
        </label>

        <input type="text" id="name" name="name" class="form-control"
            value="{{ old('name', $akun->name ?? '') }}" maxlength="255" required>

    </div>

    <div class="col-md-6 mb-3">

        <label for="email">
            Email <span class="text-danger">*</span>
        </label>

        <input type="email" id="email" name="email" class="form-control"
            value="{{ old('email', $akun->email ?? '') }}" maxlength="255" required>

    </div>

    <div class="col-md-6 mb-3">

        <label for="no_hp">Nomor HP</label>

        <input type="tel" id="no_hp" name="no_hp" class="form-control"
            value="{{ old('no_hp', $akun->no_hp ?? '') }}" maxlength="25">

    </div>

    <div class="col-md-6 mb-3">

        <label>Role Pengguna</label>

        <input type="text" class="form-control" value="Siswa" readonly>

    </div>

    <div class="col-md-6 mb-3">

        <label for="password">
            {{ $isEdit ? 'Password Baru' : 'Password' }}

            @if (!$isEdit)
                <span class="text-danger">*</span>
            @endif
        </label>

        <input type="password" id="password" name="password" class="form-control" minlength="8" maxlength="72"
            autocomplete="new-password" @if (!$isEdit) required @endif>

        <small class="text-muted">
            {{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}
        </small>

    </div>

    <div class="col-md-6 mb-3">

        <label for="password_confirmation">
            Konfirmasi Password
        </label>

        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
            autocomplete="new-password" @if (!$isEdit) required @endif>

    </div>

    <div class="col-md-12 mb-3">

        <label for="siswa_id">
            Hubungkan dengan Data Siswa
        </label>

        <select name="siswa_id" id="siswa_id" class="form-select">

            <option value="">
                -- Belum Terhubung --
            </option>

            @foreach ($daftarSiswa as $siswa)
                <option value="{{ $siswa->id }}" @selected(old('siswa_id', $akun->siswa->id ?? '') == $siswa->id)>

                    {{ $siswa->nis }} -
                    {{ $siswa->nama_siswa }} -
                    {{ $siswa->status }}

                </option>
            @endforeach

        </select>

        <small class="text-muted">
            Pilih data siswa yang benar-benar sesuai dengan
            pemilik akun.
        </small>

    </div>

</div>

<div class="alert alert-light-info mt-3">

    <i class="bi bi-info-circle"></i>

    Akun yang belum terhubung tidak dapat mengakses
    data akademik pribadi setelah fitur POV Siswa
    diintegrasikan.

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.akun.index') }}" class="btn btn-secondary">
        Kembali
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i>
        Simpan Data
    </button>

</div>
