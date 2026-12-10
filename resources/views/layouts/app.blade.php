<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    @include('partials.navbar')

    <main class="container-fluid py-4 px-0">

        @if (session('success'))
            <div class="container-fluid px-4">
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')

    </main>

    {{-- Memuat jQuery untuk fitur AJAX --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- Tempat JavaScript tambahan dari halaman --}}
    @stack('scripts')

</body>
</html>