@extends('layouts.public', [
    'title' => 'Terms of Service — Shortly',
    'description' => 'Simple, plain-English terms for using Shortly.',
])

@section('content')
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-3xl px-5 sm:px-6">
            <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Legal</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Terms of Service</h1>
            <p class="mt-2 font-mono text-xs text-muted">Last updated: {{ date('F Y') }}</p>

            <div class="mt-8 space-y-6 rounded-2xl border border-line bg-ivory p-6 text-sm leading-relaxed text-ink-2 shadow-warm-sm sm:p-8">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">1. Acceptable use</h2>
                    <p class="mt-2">
                        You may use Shortly to shorten legitimate, lawful URLs. Do not use Shortly to distribute phishing pages, malware, spam campaigns, or illegal content. We reserve the right to deactivate or remove abusive links without notice.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">2. Rate limits &amp; availability</h2>
                    <p class="mt-2">
                        Guest shortening is rate-limited to keep the service fast and abuse-free. Shortly is provided "as is" without uptime guarantees, though we work hard to keep redirects fast and reliable.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">3. Link expiration &amp; ownership</h2>
                    <p class="mt-2">
                        Expired or deactivated links return a 404 page and stop redirecting. You are responsible for the destinations your short links point to.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">4. Contact</h2>
                    <p class="mt-2">
                        To report an abusive link or ask about these terms, message
                        <a href="https://x.com/kingsleyxop" target="_blank" rel="noreferrer" class="font-semibold text-terracotta-ink hover:underline">@kingsleyxop</a> or use the
                        <a href="{{ route('feedback') }}" class="font-semibold text-terracotta-ink hover:underline">Feedback page</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
