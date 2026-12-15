<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Link not found — Shortly</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,600;1,9..144,500&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen items-center justify-center bg-cream px-5 text-ink antialiased">
    <div class="shortly-sunlit pointer-events-none fixed inset-0"></div>
    <div class="shortly-grid-bg pointer-events-none fixed inset-0 opacity-70"></div>
    <div class="shortly-grain pointer-events-none fixed inset-0"></div>

    <div class="relative z-10 w-full max-w-md rounded-2xl border border-line bg-ivory p-8 text-center shadow-warm-lg">
        <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-line bg-sand/70 px-3 py-1 font-mono text-xs font-medium text-terracotta-ink">
            404 · Link unavailable
        </div>

        <h1 class="mt-5 font-display text-3xl font-semibold tracking-tight text-ink">
            This link has <span class="italic text-terracotta">expired</span> or doesn't exist.
        </h1>

        <p class="mt-3 text-sm leading-relaxed text-muted">
            The short URL you followed may have been paused by its owner, passed its expiration date, or mistyped.
        </p>

        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <a
                href="{{ route('home') }}"
                class="inline-flex h-10 items-center gap-2 rounded-xl bg-terracotta px-5 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover"
            >
                Shorten a new link
            </a>
        </div>
    </div>
</body>
</html>
