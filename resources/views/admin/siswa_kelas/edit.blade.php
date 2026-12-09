@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Penempatan Siswa')

@section('content')

    <div class="page-heading">

        <h3>Edit Penempatan Siswa</h3>

        <p class="text-subtitle text-muted">
            Perbarui atau pindahkan kelas siswa pada tahun ajaran yang sama.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Penempatan Siswa
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.siswa_kelas.update', $siswaKelas->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @include('admin.siswa_kelas.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
