<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard — Shortly' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Fraunces:ital,opsz,wght@0,9..144,500..700;1,9..144,400..600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="relative min-h-screen bg-cream text-ink antialiased">
    <div class="shortly-grain pointer-events-none fixed inset-0 z-0"></div>

    {{-- App Topbar --}}
    <header class="sticky top-0 z-40 border-b border-line bg-ivory/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-5 sm:px-6">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 text-ink">
                    <x-brand-mark class="h-8 w-8" />
                    <span class="font-display text-xl font-semibold tracking-tight">Shortly</span>
                </a>

                <nav class="hidden items-center gap-1 text-sm sm:flex">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-sand text-ink' : 'text-ink-2 hover:bg-sand/70 hover:text-ink' }}"
                    >
                        My Links
                    </a>
                    <a
                        href="{{ route('feedback') }}"
                        class="rounded-lg px-3 py-1.5 font-medium text-ink-2 transition-colors hover:bg-sand/70 hover:text-ink"
                    >
                        Feedback
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden text-sm font-medium text-ink-2 sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex h-9 items-center rounded-xl border border-line bg-cream px-3.5 text-xs font-semibold text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink">
                            Log out
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="relative z-10 mx-auto max-w-6xl px-5 py-8 sm:px-6">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <x-toast />
    @livewireScripts
</body>
</html>
