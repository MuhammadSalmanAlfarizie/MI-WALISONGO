@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Mata Pelajaran')

@section('content')

    <div class="page-heading">

        <h3>Edit Mata Pelajaran</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi mata pelajaran MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Mata Pelajaran
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.mata_pelajaran.update', $mataPelajaran->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @include('admin.mata_pelajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
