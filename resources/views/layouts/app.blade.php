<!DOCTYPE html>
<html lang="nl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoMarkt') — Jouw Autodealer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body:    ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50:  '#fff7ed',
                            100: '#ffedd5',
                            400: '#fb923c',
                            500: '#f97316',
                            600: '#ea580c',
                            700: '#c2410c',
                            900: '#7c2d12',
                        },
                        surface: '#0f0f0f',
                        card:    '#1a1a1a',
                        border:  '#2a2a2a',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,h5,h6,.font-display { font-family: 'Syne', sans-serif; }
        .plate-input { letter-spacing: .2em; text-transform: uppercase; }
        .fade-in { animation: fadeUp .4s ease both; }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(12px); }
            to   { opacity:1; transform:translateY(0); }
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 2px #f97316;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f0f0f; }
        ::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 3px; }
    </style>
    @livewireStyles
</head>
<body class="bg-surface text-white min-h-full antialiased">

{{-- Top bar --}}
<div class="border-b border-border">
    <div class="max-w-6xl mx-auto px-6 h-14 flex items-center justify-between">
        <div class="flex items-center gap-6">
            <a href="{{ route('listings.index') }}"
               class="font-display text-lg font-800 tracking-tight text-white hover:text-brand-400 transition-colors">
                AUTO<span class="text-brand-500">MARKT</span>
            </a>
            <a href="{{ route('listings.index') }}"
               class="text-sm font-medium {{ request()->routeIs('listings.*') && !request()->routeIs('listings.show') ? 'text-brand-400' : 'text-zinc-400 hover:text-white' }} transition-colors">
                Aanbod
            </a>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('cars.index') }}"
                   class="text-sm font-medium {{ request()->routeIs('cars.*') ? 'text-brand-400' : 'text-zinc-400 hover:text-white' }} transition-colors">
                    Mijn auto's
                </a>
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.tags') }}"
                       class="text-sm font-medium {{ request()->routeIs('admin.*') ? 'text-brand-400' : 'text-zinc-400 hover:text-white' }} transition-colors">
                        Beheer
                    </a>
                @endif
                <span class="text-zinc-600 text-sm">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-zinc-400 hover:text-white text-sm transition-colors">
                        Uitloggen
                    </button>
                </form>
                <a href="{{ route('cars.create') }}"
                   class="bg-brand-500 hover:bg-brand-600 text-white text-sm font-display font-600 px-4 py-2 rounded-lg transition-colors">
                    + Auto aanbieden
                </a>
            @else
                <a href="{{ route('login') }}" class="text-zinc-400 hover:text-white text-sm transition-colors">Inloggen</a>
                <a href="{{ route('register') }}"
                   class="bg-brand-500 hover:bg-brand-600 text-white text-sm font-display font-600 px-4 py-2 rounded-lg transition-colors">
                    Registreren
                </a>
            @endauth
        </div>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-950 border-b border-emerald-800 text-emerald-300 text-sm text-center py-3 px-6 fade-in">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-950 border-b border-red-800 text-red-300 text-sm text-center py-3 px-6 fade-in">
        {{ session('error') }}
    </div>
@endif

<main class="max-w-6xl mx-auto px-6 py-10">
    @yield('content')
</main>

@livewireScripts
@stack('scripts')
</body>
</html>
