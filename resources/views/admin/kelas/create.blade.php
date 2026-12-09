@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Kelas')

@section('content')

    <div class="page-heading">

        <h3>Tambah Kelas</h3>

        <p class="text-subtitle text-muted">
            Tambahkan data kelas baru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Tambah Kelas
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.kelas.store') }}" method="POST">

                        @csrf

                        @include('admin.kelas.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
