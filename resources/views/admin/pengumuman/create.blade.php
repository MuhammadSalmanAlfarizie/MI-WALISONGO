@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Tambah Pengumuman</h3>

        <p class="text-subtitle text-muted">
            Buat informasi atau pengumuman baru untuk siswa.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Tambah Pengumuman
                    </h5>

                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.pengumuman.store') }}">

                        @csrf

                        @include('admin.pengumuman.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
