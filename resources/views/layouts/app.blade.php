<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Mazer Admin Dashboard</title>

    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/app.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('assets/compiled/css/iconly.css') }}">
</head>

<body>

    <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>

    <div id="app">

        {{-- Sidebar --}}
        @include($sidebar ?? 'layouts.sidebar-admin')

        <div id="main">

            {{-- Header --}}
            @include('layouts.header')

            {{-- Konten Halaman --}}
            @yield('content')

            {{-- Footer --}}
            @include('layouts.footer')

        </div>

    </div>

    <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>

    <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

    <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

    <!-- Need: Apexcharts -->
    <script src="{{ asset('assets/extensions/apexcharts/apexcharts.min.js') }}"></script>

    @stack('scripts')

</body>

</html>
