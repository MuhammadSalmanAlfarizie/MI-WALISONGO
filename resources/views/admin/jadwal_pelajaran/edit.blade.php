@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Jadwal Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Edit Jadwal Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi jadwal pembelajaran.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Form Edit Jadwal Pelajaran
                    </h5>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.jadwal_pelajaran.update', $jadwalPelajaran->id) }}">

                        @csrf
                        @method('PUT')

                        @include('admin.jadwal_pelajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
