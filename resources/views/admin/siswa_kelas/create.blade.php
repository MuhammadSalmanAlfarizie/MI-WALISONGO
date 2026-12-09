@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tempatkan Siswa')

@section('content')

    <div class="page-heading">

        <h3>Tempatkan Siswa</h3>

        <p class="text-subtitle text-muted">
            Masukkan siswa ke dalam kelas pada tahun ajaran aktif.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Penempatan Siswa
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.siswa_kelas.store') }}" method="POST">

                        @csrf

                        @include('admin.siswa_kelas.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
