<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Shortly — Fast URL Shortener & Privacy-First Click Analytics' }}</title>
    <meta name="description" content="{{ $description ?? 'Shorten long URLs in seconds, customize aliases, set expiration dates, and inspect privacy-first click analytics.' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Fraunces:ital,opsz,wght@0,9..144,500..700;1,9..144,400..600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="relative min-h-screen overflow-x-hidden bg-cream text-ink antialiased selection:bg-terracotta-soft selection:text-terracotta-ink">
    {{-- Subtle paper grain across the whole canvas --}}
    <div class="shortly-grain pointer-events-none fixed inset-0 z-0"></div>

    {{-- Sticky Warm Navbar --}}
    <header class="sticky top-0 z-40 border-b border-line/80 bg-cream/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-5 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-ink transition-opacity hover:opacity-90">
                <x-brand-mark class="h-8 w-8" />
                <span class="font-display text-xl font-semibold tracking-tight">Shortly</span>
            </a>

            <nav class="hidden items-center gap-1 rounded-full border border-line bg-ivory/80 p-1 text-sm shadow-warm-sm md:flex">
                <a href="{{ route('home') }}#how-it-works" class="rounded-full px-3.5 py-1.5 font-medium text-ink-2 transition-colors hover:bg-sand hover:text-ink">How it works</a>
                <a href="{{ route('home') }}#features" class="rounded-full px-3.5 py-1.5 font-medium text-ink-2 transition-colors hover:bg-sand hover:text-ink">Features</a>
                <a href="{{ route('home') }}#analytics" class="rounded-full px-3.5 py-1.5 font-medium text-ink-2 transition-colors hover:bg-sand hover:text-ink">Analytics</a>
                <a href="{{ route('feedback') }}" class="rounded-full px-3.5 py-1.5 font-medium text-ink-2 transition-colors hover:bg-sand hover:text-ink">Feedback</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-terracotta px-4 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover">
                        <span>Dashboard</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex h-9 items-center rounded-xl border border-line bg-ivory px-3.5 text-sm font-semibold text-ink shadow-warm-sm transition-colors hover:border-line-strong hover:bg-sand">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-terracotta px-4 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover">
                        <span>Get started</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="relative z-10">
        @yield('content')
    </main>

    {{-- Rich Editorial Footer --}}
    <footer class="relative z-10 border-t border-line bg-ivory/70">
        <div class="mx-auto max-w-6xl px-5 py-12 sm:px-6">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <x-brand-mark class="h-7 w-7" />
                        <span class="font-display text-lg font-semibold tracking-tight text-ink">Shortly</span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-muted">
                        Fast short links, custom aliases, auto-expiring URLs, and privacy-first click analytics—built cleanly with Laravel &amp; Livewire.
                    </p>
                    <div class="mt-5 flex items-center gap-2.5">
                        <a
                            href="https://x.com/kingsleyxop"
                            target="_blank"
                            rel="noreferrer"
                            aria-label="Follow on X"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-line bg-cream text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a
                            href="https://github.com/BoyAlone99935"
                            target="_blank"
                            rel="noreferrer"
                            aria-label="View GitHub"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-line bg-cream text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 md:col-span-7">
                    <div>
                        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">Product</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm text-muted">
                            <li><a href="{{ route('home') }}" class="transition-colors hover:text-ink">Guest Shortener</a></li>
                            <li><a href="{{ route('home') }}#features" class="transition-colors hover:text-ink">Features</a></li>
                            <li><a href="{{ route('home') }}#analytics" class="transition-colors hover:text-ink">Click Analytics</a></li>
                            <li><a href="{{ route('register') }}" class="transition-colors hover:text-ink">Create Account</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">Support &amp; Legal</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm text-muted">
                            <li><a href="{{ route('feedback') }}" class="transition-colors hover:text-ink">Feedback</a></li>
                            <li><a href="{{ route('privacy') }}" class="transition-colors hover:text-ink">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}" class="transition-colors hover:text-ink">Terms of Service</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold tracking-wider text-ink uppercase">Builder</h3>
                        <ul class="mt-3.5 space-y-2.5 text-sm text-muted">
                            <li><a href="https://x.com/kingsleyxop" target="_blank" rel="noreferrer" class="transition-colors hover:text-ink">X / @kingsleyxop</a></li>
                            <li><a href="https://github.com/BoyAlone99935" target="_blank" rel="noreferrer" class="transition-colors hover:text-ink">GitHub</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6 text-xs text-muted">
                <p>&copy; {{ date('Y') }} Shortly. Built in public by <a href="https://x.com/kingsleyxop" target="_blank" rel="noreferrer" class="font-medium text-ink hover:underline">@kingsleyxop</a>.</p>
                <p class="font-mono text-[11px]">Privacy-first redirects · SHA-256 IP hashing</p>
            </div>
        </div>
    </footer>

    <x-toast />
    @livewireScripts
</body>
</html>
