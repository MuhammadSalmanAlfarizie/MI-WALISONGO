@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Tambah Guru')

@section('content')

    <div class="page-heading">

        <h3>Tambah Guru</h3>

        <p class="text-subtitle text-muted">
            Tambahkan data guru baru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Form Tambah Guru
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        @include('admin.guru.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
