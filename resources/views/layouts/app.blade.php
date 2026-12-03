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
            ['admin.schedule.index', 'Jadwal Lapangan', 'calendar-check', ['admin.schedule.*']],
            ['admin.bookings.index', 'Data Booking', 'calendar', ['admin.bookings.*']],
        ]
        : [
            ['fields.index', 'Lapangan', 'grid', ['fields.*', 'bookings.create']],
            ['bookings.history', 'Riwayat', 'clock', ['bookings.history']],
        ];
@endphp

<div class="shell">
    <aside class="sidebar">
        <div class="sidebar-header">
            <a class="logo" href="{{ $admin ? route('admin.dashboard') : route('fields.index') }}"><x-icon name="ball"/>FutsalHub</a>
            <button class="nav-toggle" type="button" data-mobile-nav aria-controls="{{ $admin ? 'admin-nav' : 'user-nav' }}" aria-expanded="false" aria-label="{{ $admin ? 'Buka menu admin' : 'Buka menu pengguna' }}">
                <x-icon name="menu"/>
            </button>
        </div>
        <div class="sidebar-body" id="{{ $admin ? 'admin-nav' : 'user-nav' }}" data-nav-panel>
            <small>{{ $admin ? 'Menu admin' : 'Menu pengguna' }}</small>
            @foreach($links as [$routeName, $label, $icon, $activeRoutes])
                <a class="lk {{ request()->routeIs(...$activeRoutes) ? 'on' : '' }}" href="{{ route($routeName) }}">
                    <x-icon :name="$icon"/>{{ $label }}
                </a>
            @endforeach
            <div class="sep"></div>
            @include('partials.tools')
        </div>
    </aside>
    <main class="page-main">
        @include('partials.flash')
        @yield('content')
    </main>
</div>
</body>
</html>
