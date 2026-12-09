@php
    $isEdit = isset($pengumuman);
@endphp

@if ($errors->any())

    <div class="alert alert-danger">

        <strong>
            Periksa kembali data yang dimasukkan.
        </strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="row">

    <!-- Judul Pengumuman -->
    <div class="col-md-12">

        <div class="form-group mb-3">

            <label for="judul">
                Judul Pengumuman
                <span class="text-danger">*</span>
            </label>

            <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror"
                value="{{ old('judul', $pengumuman->judul ?? '') }}" placeholder="Masukkan judul pengumuman"
                maxlength="255" required>

            @error('judul')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <!-- Isi Pengumuman -->
    <div class="col-md-12">

        <div class="form-group mb-3">

            <label for="isi">
                Isi Pengumuman
                <span class="text-danger">*</span>
            </label>

            <textarea name="isi" id="isi" rows="10" maxlength="10000"
                class="form-control @error('isi') is-invalid @enderror" placeholder="Tuliskan isi pengumuman di sini..." required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>

            @error('isi')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <small class="text-muted">
                Maksimal 10.000 karakter.
            </small>

        </div>

    </div>

    <!-- Status Pengumuman -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label for="status">
                Status Pengumuman
                <span class="text-danger">*</span>
            </label>

            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>

                <option value="draft" @selected(old('status', $pengumuman->status ?? 'draft') === 'draft')>
                    Draft
                </option>

                <option value="published" @selected(old('status', $pengumuman->status ?? 'draft') === 'published')>
                    Dipublikasikan
                </option>

            </select>

            @error('status')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <!-- Pembuat Pengumuman -->
    <div class="col-md-6">

        <div class="form-group mb-3">

            <label>Dibuat Oleh</label>

            <input type="text" class="form-control"
                value="{{ $isEdit ? $pengumuman->user?->name ?? '-' : auth()->user()->name }}" readonly>

            <small class="text-muted">
                Diisi otomatis berdasarkan akun pembuat.
            </small>

        </div>

    </div>

    @if ($isEdit)
        <div class="col-md-6">

            <div class="form-group mb-3">

                <label>Tanggal Publikasi</label>

                <input type="text" class="form-control"
                    value="{{ $pengumuman->published_at?->format('d-m-Y H:i') ?? 'Belum dipublikasikan' }}" readonly>

            </div>

        </div>
    @endif

</div>

<div class="alert alert-light-info mt-3">

    <strong>
        <i class="bi bi-info-circle"></i>
        Ketentuan Pengumuman
    </strong>

    <ul class="mb-0 mt-2">

        <li>
            Draft hanya dapat dilihat oleh Admin.
        </li>

        <li>
            Pengumuman yang dipublikasikan dapat dilihat siswa
            setelah fitur pengumuman siswa diintegrasikan.
        </li>

        <li>
            Tanggal publikasi diisi otomatis oleh sistem.
        </li>

        <li>
            Ubah status menjadi draft untuk membatalkan publikasi.
        </li>

    </ul>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">

        Kembali

    </a>

    <button type="submit" class="btn btn-primary">

        <i class="bi bi-save"></i>
        Simpan Data

    </button>

</div>
