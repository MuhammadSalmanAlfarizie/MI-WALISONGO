@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Tahun Ajaran')

@section('content')

    <div class="page-heading">

        <h3>Edit Tahun Ajaran</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi tahun ajaran MI Walisongo.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Tahun Ajaran
                    </h5>

                </div>

                <div class="card-body">

                    <form action="{{ route('admin.tahun_ajaran.update', $tahunAjaran->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @include('admin.tahun_ajaran.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
