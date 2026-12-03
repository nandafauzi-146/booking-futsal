<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FutsalHub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        try {
            const theme = localStorage.getItem('theme');
            if (theme) document.documentElement.dataset.theme = theme;
        } catch {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.flash')
    <main class="login">
        <div class="box">
            <a class="logo guest-logo" href="{{ route('login') }}"><x-icon name="ball"/>FutsalHub</a>
            @yield('content')
        </div>
    </main>
</body>
</html>
