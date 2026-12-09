@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Siswa')

@section('content')

    <div class="page-heading">

        <h3>Tambah Siswa</h3>

        <p class="text-subtitle text-muted">
            Tambahkan data siswa baru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Tambah Siswa
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.siswa.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        @include('admin.siswa.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
