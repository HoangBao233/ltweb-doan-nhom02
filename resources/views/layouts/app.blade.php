<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ClassQuiz - Hệ thống thi trắc nghiệm trực tuyến cho lớp học">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Trang chủ') | ClassQuiz</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v={{ filemtime(public_path('favicon.svg')) }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}">
    <link rel="stylesheet" href="{{ asset('css/giao-dien.css') }}?v={{ filemtime(public_path('css/giao-dien.css')) }}">
    @stack('styles')
</head>
<body class="trang">
    @include('partials.header')

    <main class="noi-dung-chinh">
        @yield('content')
    </main>

    @include('partials.footer')
    <script src="{{ asset('js/header.js') }}?v={{ filemtime(public_path('js/header.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
