<!DOCTYPE html>
<html lang="nl" class="h-full" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoMarkt') — Jouw Autodealer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--color-surface); }
        ::-webkit-scrollbar-thumb { background: var(--color-border); border-radius: var(--radius-full); }
    </style>
</head>
<body class="bg-surface text-white min-h-full antialiased font-body">

<div class="nav-header">
    <div class="nav-header-inner">
        <div class="nav-left">
            <a href="{{ route('listings.index') }}" class="brand-logo">AUTO<span>MARKT</span></a>
            <a href="{{ route('listings.index') }}" class="nav-link {{ request()->routeIs('listings.index') ? 'nav-link-active' : 'nav-link-inactive' }}">Aanbod</a>
        </div>
        <div class="nav-right">
            @auth
                <a href="{{ route('cars.index') }}" class="nav-link {{ request()->routeIs('cars.*') ? 'nav-link-active' : 'nav-link-inactive' }}">Mijn auto's</a>
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.tags') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : 'nav-link-inactive' }}">Beheer</a>
                @endif
                <span class="text-zinc-600 text-sm">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="nav-link nav-link-inactive">Uitloggen</button>
                </form>
                <a href="{{ route('cars.create') }}" class="btn btn-primary btn-sm">+ Auto aanbieden</a>
            @else
                <a href="{{ route('login') }}" class="nav-link nav-link-inactive">Inloggen</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Registreren</a>
            @endauth
        </div>
    </div>
</div>

@if(session('success'))
    <x-alert type="success" :message="session('success')" />
@endif
@if(session('error'))
    <x-alert type="error" :message="session('error')" />
@endif

<main class="page-container">
    @yield('content')
</main>

@stack('scripts')
</body>
</html>
