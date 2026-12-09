@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Tahun Ajaran')

@section('content')

    <div class="page-heading">

        <h3>Tambah Tahun Ajaran</h3>

        <p class="text-subtitle text-muted">
            Tambahkan tahun ajaran baru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Tambah Tahun Ajaran
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.tahun_ajaran.store') }}" method="POST">

                        @csrf

                        @include('admin.tahun_ajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
