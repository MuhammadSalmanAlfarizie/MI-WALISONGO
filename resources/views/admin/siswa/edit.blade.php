@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Siswa')

@section('content')

    <div class="page-heading">

        <h3>Edit Siswa</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi data siswa MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Siswa
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        @include('admin.siswa.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
