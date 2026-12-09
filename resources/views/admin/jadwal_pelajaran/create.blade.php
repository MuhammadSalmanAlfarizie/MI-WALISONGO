@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Jadwal Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Tambah Jadwal Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Tambahkan jadwal pembelajaran baru.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Form Tambah Jadwal Pelajaran
                    </h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.jadwal_pelajaran.store') }}">

                        @csrf

                        @include('admin.jadwal_pelajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
