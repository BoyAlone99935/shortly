@extends('layouts.public', [
    'title' => 'Privacy Policy — Shortly',
    'description' => 'How Shortly handles links, accounts, and privacy-first click analytics.',
])

@section('content')
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-5 sm:px-6">
            <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Legal</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Privacy Policy</h1>
            <p class="mt-2 font-mono text-xs text-muted">Last updated: {{ date('F Y') }}</p>

            <div class="mt-8 space-y-6 rounded-2xl border border-line bg-ivory p-6 text-sm leading-relaxed text-ink-2 shadow-warm-sm sm:p-8">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">1. What we collect</h2>
                    <p class="mt-2">
                        When you create an account, we store your name, email address, and a securely hashed password. When you shorten a URL (as a guest or registered user), we store the target URL, short code, and any optional expiration timestamp you set.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">2. Privacy-first click analytics</h2>
                    <p class="mt-2">
                        When someone visits a Shortly link, we record aggregate telemetry: click timestamp, referrer domain, general device category (desktop, mobile, tablet), and country. To estimate unique visitors without storing personal IP logs, visitor IP addresses are immediately hashed using <code class="rounded bg-sand px-1.5 py-0.5 font-mono text-xs text-ink">SHA-256</code>.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">3. Cookies &amp; data sharing</h2>
                    <p class="mt-2">
                        We only use essential session cookies for authentication and CSRF protection. We never sell your data, run third-party ad trackers on redirects, or share your links with data brokers.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">4. Questions or removal</h2>
                    <p class="mt-2">
                        You can delete your links anytime from your dashboard. For account or privacy requests, reach out via our
                        <a href="{{ route('feedback') }}" class="font-semibold text-terracotta-ink hover:underline">Feedback page</a> or
                        <a href="https://x.com/kingsleyxop" target="_blank" rel="noreferrer" class="font-semibold text-terracotta-ink hover:underline">@kingsleyxop</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
