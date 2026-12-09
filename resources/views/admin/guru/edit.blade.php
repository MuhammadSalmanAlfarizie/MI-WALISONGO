@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Guru')

@section('content')

    <div class="page-heading">

        <h3>Edit Guru</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi data guru MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">
                    <h5 class="card-title">
                        Form Edit Guru
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        @include('admin.guru.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
