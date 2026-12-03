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
@php
    $admin = auth()->user()->isAdmin();
    $links = $admin
        ? [
            ['admin.dashboard', 'Dashboard', 'home', ['admin.dashboard']],
            ['admin.fields.index', 'Data Lapangan', 'grid', ['admin.fields.*']],
            ['admin.bookings.index', 'Data Booking', 'calendar', ['admin.bookings.*']],
        ]
        : [
            ['fields.index', 'Lapangan', 'grid', ['fields.*', 'bookings.create']],
            ['bookings.history', 'Riwayat', 'clock', ['bookings.history']],
        ];
@endphp

@if($admin)
    <div class="shell">
        <aside class="sidebar">
            <a class="logo" href="{{ route('admin.dashboard') }}"><x-icon name="ball"/>FutsalHub</a>
            <small>Menu admin</small>
            @foreach($links as [$routeName, $label, $icon, $activeRoutes])
                <a class="lk {{ request()->routeIs(...$activeRoutes) ? 'on' : '' }}" href="{{ route($routeName) }}">
                    <x-icon :name="$icon"/>{{ $label }}
                </a>
            @endforeach
            <div class="sep"></div>
            @include('partials.tools')
        </aside>
        <main class="page-main">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
@else
    <header class="top">
        <div class="top-inner">
            <a class="logo" href="{{ route('fields.index') }}"><x-icon name="ball"/>FutsalHub</a>
            <div class="sp"></div>
            @foreach($links as [$routeName, $label, $icon, $activeRoutes])
                <a class="lk {{ request()->routeIs(...$activeRoutes) ? 'on' : '' }}" href="{{ route($routeName) }}">
                    <x-icon :name="$icon"/>{{ $label }}
                </a>
            @endforeach
            @include('partials.tools')
        </div>
    </header>
    <main class="page-main">
        @include('partials.flash')
        @yield('content')
    </main>
@endif
</body>
</html>
