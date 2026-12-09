@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Akun')

@section('content')

    <div class="page-heading">
        <h3>Edit Akun</h3>
        <p class="text-subtitle text-muted">
            Perbarui informasi akun siswa.
        </p>
    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">Form Edit Akun</h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.akun.update', $akun->id) }}">

                        @csrf
                        @method('PUT')

                        @include('admin.akun.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
