@extends('layouts.app', ['sidebar' => 'layouts.sidebar-admin'])

@section('title', 'Edit Pengumuman')

@section('content')

    <div class="page-heading">

        <h3>Edit Pengumuman</h3>

        <p class="text-subtitle text-muted">
            Perbarui informasi dan status pengumuman.
        </p>

    </div>

    <div class="page-content">

        <section class="section">

            <div class="card">

                <div class="card-header">

                    <h5 class="card-title">
                        Form Edit Pengumuman
                    </h5>

                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman->id) }}">

                        @csrf
                        @method('PUT')

                        @include('admin.pengumuman.form')

                    </form>

                </div>

            </div>

        </section>

    </div>

@endsection
