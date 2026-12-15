<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Shortly' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Fraunces:ital,opsz,wght@0,9..144,500..700;1,9..144,400..600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="relative min-h-screen overflow-x-hidden bg-cream text-ink antialiased">
    {{-- Warm sunlit atmosphere + fading grid --}}
    <div class="shortly-sunlit pointer-events-none fixed inset-0 z-0"></div>
    <div class="shortly-grid-bg pointer-events-none fixed inset-0 z-0 opacity-75"></div>
    <div class="shortly-grain pointer-events-none fixed inset-0 z-0"></div>

    <div class="relative z-10 flex min-h-screen flex-col justify-between px-5 py-8 sm:px-6">
        {{-- Top brand bar --}}
        <div class="mx-auto flex w-full max-w-5xl items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-ink transition-opacity hover:opacity-85">
                <x-brand-mark class="h-8 w-8" />
                <span class="font-display text-xl font-semibold tracking-tight">Shortly</span>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-2 transition-colors hover:text-ink">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                <span>Back to home</span>
            </a>
        </div>

        {{-- Centered Auth Card --}}
        <main class="mx-auto my-10 w-full max-w-[430px]">
            {{ $slot }}
        </main>

        {{-- Minimal Footer --}}
        <footer class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-3 text-xs text-muted">
            <span>&copy; {{ date('Y') }} Shortly</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('feedback') }}" class="transition-colors hover:text-ink">Feedback</a>
                <a href="{{ route('privacy') }}" class="transition-colors hover:text-ink">Privacy</a>
                <a href="{{ route('terms') }}" class="transition-colors hover:text-ink">Terms</a>
            </div>
        </footer>
    </div>

    <x-toast />
    @livewireScripts
</body>
</html>
