@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Kelas')

@section('content')

    <div class="page-heading">

        <h3>Edit Kelas</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi data kelas MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Kelas
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @include('admin.kelas.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
