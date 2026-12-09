@extends('layouts.app', [
    'sidebar' => auth()->user()->role === 'admin' ? 'layouts.sidebar-admin' : 'layouts.sidebar-siswa',
])

@section('title', 'Edit Profil')

@section('content')

    <div class="page-heading">
        <h3>Edit Profil</h3>
        <p class="text-subtitle text-muted">
            Perbarui informasi pribadi dan foto profil.
        </p>
    </div>

    <div class="page-content">

        <div class="card">

            <div class="card-header">
                <h5 class="card-title">Form Edit Profil</h5>
            </div>

            <div class="card-body">

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-4 text-center mb-4">

                            @if ($user->foto && \Illuminate\Support\Facades\Storage::disk('local')->exists($user->foto))
                                <img id="previewFoto" src="{{ route('profile.foto') }}" class="rounded-circle"
                                    alt="Foto Profil" style="width:120px;height:120px;object-fit:cover;">
                            @else
                                <img id="previewFoto" src="{{ asset('assets/compiled/jpg/1.jpg') }}" class="rounded-circle"
                                    alt="Foto Profil Default" style="width:120px;height:120px;object-fit:cover;">
                            @endif

                            <div class="mt-3">

                                <label for="foto">Foto Profil</label>

                                <input type="file" id="foto" name="foto" class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    JPG, JPEG, PNG, WEBP.
                                    Maksimal 2 MB.
                                </small>

                            </div>

                        </div>

                        <div class="col-md-8">

                            <div class="mb-3">

                                <label for="name">Nama Lengkap</label>

                                <input type="text" id="name" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" maxlength="255" required>

                            </div>

                            <div class="mb-3">

                                <label for="email">Email</label>

                                <input type="email" id="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" maxlength="255" required>

                            </div>

                            <div class="mb-3">

                                <label for="no_hp">Nomor HP</label>

                                <input type="tel" id="no_hp" name="no_hp" class="form-control"
                                    value="{{ old('no_hp', $user->no_hp) }}" maxlength="25">

                            </div>

                            <div class="mb-3">

                                <label>Role Pengguna</label>

                                <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>

                            </div>

                            <div class="mb-3">

                                <label for="current_password">
                                    Konfirmasi Password Saat Ini
                                </label>

                                <input type="password" id="current_password" name="current_password" class="form-control"
                                    autocomplete="current-password" required>

                                <small class="text-muted">
                                    Diperlukan untuk memastikan perubahan
                                    dilakukan oleh pemilik akun.
                                </small>

                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        const inputFoto = document.getElementById('foto');
        const previewFoto = document.getElementById('previewFoto');

        inputFoto.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(event) {
                    previewFoto.src = event.target.result;
                };

                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
