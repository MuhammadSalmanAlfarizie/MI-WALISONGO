@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Mata Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Tambah Mata Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Tambahkan data mata pelajaran baru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Tambah Mata Pelajaran
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.mata_pelajaran.store') }}" method="POST">

                        @csrf

                        @include('admin.mata_pelajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
