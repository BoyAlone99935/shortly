@extends('layouts.public')

@section('content')
    {{-- =====================================================================
         HERO SECTION (SPICED-UP SUNLIT CREAM + FADING ARCHITECTURAL GRID)
         ===================================================================== --}}
    <section class="relative overflow-hidden border-b border-line">
        <div class="shortly-sunlit pointer-events-none absolute inset-0"></div>
        <div class="shortly-grid-bg pointer-events-none absolute inset-0 opacity-80"></div>

        {{-- Subtle decorative floating link pills on wide screens --}}
        <div class="pointer-events-none absolute top-24 left-8 hidden items-center gap-2 rounded-full border border-line bg-ivory/90 px-3.5 py-1.5 text-xs shadow-warm-sm xl:flex">
            <span class="h-2 w-2 rounded-full bg-forest"></span>
            <span class="font-mono font-medium text-ink">/launch-26</span>
            <span class="text-muted">4,218 clicks</span>
        </div>

        <div class="pointer-events-none absolute top-36 right-10 hidden items-center gap-2 rounded-full border border-line bg-ivory/90 px-3.5 py-1.5 text-xs shadow-warm-sm xl:flex">
            <span class="font-mono font-semibold text-terracotta-ink">302</span>
            <span class="text-ink-2">Async click tracking</span>
        </div>

        <div class="relative mx-auto max-w-5xl px-5 pt-16 pb-20 text-center sm:px-6 sm:pt-24 sm:pb-24">
            <div class="inline-flex items-center gap-2 rounded-full border border-line bg-ivory/90 px-3.5 py-1.5 text-xs font-medium text-ink-2 shadow-warm-sm">
                <span class="h-2 w-2 rounded-full bg-terracotta"></span>
                <span>No sign-up needed · Custom aliases &amp; privacy-first analytics</span>
            </div>

            <h1 class="mx-auto mt-6 max-w-3xl font-display text-4xl font-semibold tracking-tight text-ink sm:text-6xl sm:leading-[1.06]">
                Short links built for <span class="italic text-terracotta">speed and clarity.</span>
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-muted sm:text-lg">
                Turn messy URLs into crisp, memorable slugs in one click—with optional expiration dates and real-time click telemetry.
            </p>

            {{-- Live GuestShortener Livewire Component --}}
            <div class="mt-10">
                <livewire:guest-shortener />
            </div>

            {{-- Grounded Spec Strip --}}
            <div class="mx-auto mt-10 flex max-w-xl flex-wrap items-center justify-center gap-x-8 gap-y-3 text-xs text-muted">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-terracotta" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                    Instant 302 redirects
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-terracotta" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                    SHA-256 hashed IPs
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-terracotta" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                    Zero tracking cookies
                </span>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         HOW IT WORKS (3-STEP EDITORIAL STRIP)
         ===================================================================== --}}
    <section id="how-it-works" class="border-b border-line bg-ivory/60 py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="max-w-xl">
                <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">How it works</p>
                <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    From messy URL to clean insight in <span class="italic">three steps.</span>
                </h2>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-terracotta-soft font-mono text-xs font-semibold text-terracotta-ink">01</span>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Paste &amp; customize</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Drop in any URL. Keep a crisp 6-character code or pick a custom slug like <span class="font-mono text-ink">/launch-26</span> with an optional expiry date.
                    </p>
                </div>

                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-terracotta-soft font-mono text-xs font-semibold text-terracotta-ink">02</span>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Share anywhere</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Post it on X, GitHub, newsletters, or bios. Visitors hit an instant redirect while analytics are logged asynchronously in the background.
                    </p>
                </div>

                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-terracotta-soft font-mono text-xs font-semibold text-terracotta-ink">03</span>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Track every click</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        See total and unique clicks, top referrer domains, mobile vs desktop split, and countries—without storing raw visitor IP addresses.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         FEATURE BENTO GRID
         ===================================================================== --}}
    <section id="features" class="border-b border-line py-16 sm:py-20">
        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-xl">
                    <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Built for builders</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                        Everything you need, <span class="italic">nothing bloated.</span>
                    </h2>
                </div>
                <p class="max-w-sm text-sm text-muted">
                    Designed to stay fast, readable, and respectful of your audience's privacy.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-12">
                {{-- Card 1 (wide) --}}
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm md:col-span-7">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-terracotta-soft text-terracotta-ink">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9h16"/><path d="M4 15h16"/><path d="M10 3 8 21"/><path d="M16 3l-2 18"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Custom Aliases that people remember</h3>
                    <p class="mt-2 max-w-lg text-sm leading-relaxed text-muted">
                        Replace random query strings with human-friendly slugs validated for uniqueness automatically.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-2 font-mono text-xs">
                        <span class="rounded-lg border border-line bg-cream px-3 py-1.5 text-ink">shortly.app/<span class="font-semibold text-terracotta-ink">launch-26</span></span>
                        <span class="rounded-lg border border-line bg-cream px-3 py-1.5 text-ink">shortly.app/<span class="font-semibold text-terracotta-ink">q4-deck</span></span>
                        <span class="rounded-lg border border-line bg-cream px-3 py-1.5 text-ink">shortly.app/<span class="font-semibold text-terracotta-ink">demo-call</span></span>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm md:col-span-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-soft text-amber-ink">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Expiring &amp; Pausable Links</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        Perfect for flash promos, private beta invites, or event RSVPs. Set an expiry timestamp or toggle a link off anytime.
                    </p>
                </div>

                {{-- Card 3 --}}
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm md:col-span-5">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-forest-soft text-forest">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Privacy-First by Design</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">
                        We hash visitor IPs with SHA-256 to count unique clicks without ever storing personal IP logs or dropping creepy tracking cookies.
                    </p>
                </div>

                {{-- Card 4 (wide) --}}
                <div class="rounded-2xl border border-line bg-ivory p-6 shadow-warm-sm md:col-span-7">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sand text-ink">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    <h3 class="mt-4 font-display text-xl font-semibold text-ink">Zero-Lag Queued Redirects</h3>
                    <p class="mt-2 max-w-lg text-sm leading-relaxed text-muted">
                        Clicks are dispatched to a background job so your visitors get redirected immediately while Shortly parses referrers, devices, and timestamps out of band.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         INTERACTIVE MINI ANALYTICS PREVIEW
         ===================================================================== --}}
    <section id="analytics" class="border-b border-line bg-ivory/60 py-16 sm:py-20">
        <div
            x-data="{
                range: '7d',
                data: {
                    '24h': { clicks: '642', unique: '489', path: 'M 10 78 L 62 66 L 114 70 L 166 48 L 218 52 L 270 30 L 322 24 L 370 18', ref1: ['x.com', '310', 74], ref2: ['github.com', '174', 44], ref3: ['Direct', '158', 38] },
                    '7d':  { clicks: '4,218', unique: '2,940', path: 'M 10 74 L 62 58 L 114 64 L 166 36 L 218 42 L 270 22 L 322 18 L 370 12', ref1: ['x.com', '1,940', 78], ref2: ['github.com', '1,120', 48], ref3: ['Direct', '780', 34] },
                    '30d': { clicks: '14,820', unique: '9,412', path: 'M 10 80 L 62 68 L 114 54 L 166 50 L 218 34 L 270 28 L 322 16 L 370 10', ref1: ['x.com', '6,820', 82], ref2: ['github.com', '3,910', 52], ref3: ['Direct', '2,490', 36] },
                }
            }"
            class="mx-auto max-w-6xl px-5 sm:px-6"
        >
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Click Telemetry</p>
                    <h2 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                        See where every click <span class="italic text-terracotta">actually</span> comes from.
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">
                        Create a free account to unlock a clean dashboard for all your links—complete with click timelines, referrer hosts, device breakdowns, and countries.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="inline-flex h-10 items-center gap-2 rounded-xl bg-terracotta px-5 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover">
                            <span>Unlock your dashboard</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-2xl border border-line bg-ivory shadow-warm-lg">
                        {{-- Mock Panel Header --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-cream/70 px-5 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-forest"></span>
                                <span class="font-mono text-xs font-semibold text-ink">/launch-26</span>
                                <span class="rounded-full bg-forest-soft px-2 py-0.5 text-[11px] font-semibold text-forest">Active</span>
                            </div>

                            <div class="inline-flex rounded-lg border border-line bg-ivory p-0.5 text-xs">
                                <button type="button" @click="range = '24h'" :class="range === '24h' ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'" class="rounded-md px-2.5 py-1 font-medium transition-colors">24h</button>
                                <button type="button" @click="range = '7d'" :class="range === '7d' ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'" class="rounded-md px-2.5 py-1 font-medium transition-colors">7d</button>
                                <button type="button" @click="range = '30d'" :class="range === '30d' ? 'bg-ink text-ivory' : 'text-muted hover:text-ink'" class="rounded-md px-2.5 py-1 font-medium transition-colors">30d</button>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                <div class="rounded-xl border border-line bg-cream/60 p-3.5">
                                    <div class="text-[11px] font-medium text-muted">Total Clicks</div>
                                    <div class="mt-1 font-mono text-2xl font-semibold text-ink" x-text="data[range].clicks"></div>
                                </div>
                                <div class="rounded-xl border border-line bg-cream/60 p-3.5">
                                    <div class="text-[11px] font-medium text-muted">Unique Visitors</div>
                                    <div class="mt-1 font-mono text-2xl font-semibold text-ink" x-text="data[range].unique"></div>
                                </div>
                                <div class="col-span-2 rounded-xl border border-line bg-cream/60 p-3.5 sm:col-span-1">
                                    <div class="text-[11px] font-medium text-muted">Top Device</div>
                                    <div class="mt-1 font-mono text-2xl font-semibold text-terracotta-ink">Mobile</div>
                                </div>
                            </div>

                            {{-- Smooth SVG Area Curve --}}
                            <div class="mt-4 rounded-xl border border-line bg-cream/50 p-4">
                                <svg viewBox="0 0 380 96" class="h-24 w-full" fill="none">
                                    <path :d="data[range].path + ' L 370 92 L 10 92 Z'" fill="#D95D39" fill-opacity="0.11" />
                                    <path :d="data[range].path" stroke="#D95D39" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>

                            {{-- Referrer & Device Bars --}}
                            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                                <div>
                                    <div class="mb-2.5 text-[11px] font-semibold tracking-wider text-muted uppercase">Top Referrers</div>
                                    <div class="space-y-2.5 text-xs">
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2">
                                                <span x-text="data[range].ref1[0]"></span>
                                                <span class="font-mono" x-text="data[range].ref1[1]"></span>
                                            </div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full rounded-full bg-terracotta transition-all duration-300" :style="'width:' + data[range].ref1[2] + '%'"></div></div>
                                        </div>
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2">
                                                <span x-text="data[range].ref2[0]"></span>
                                                <span class="font-mono" x-text="data[range].ref2[1]"></span>
                                            </div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full rounded-full bg-terracotta transition-all duration-300" :style="'width:' + data[range].ref2[2] + '%'"></div></div>
                                        </div>
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2">
                                                <span x-text="data[range].ref3[0]"></span>
                                                <span class="font-mono" x-text="data[range].ref3[1]"></span>
                                            </div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full rounded-full bg-terracotta transition-all duration-300" :style="'width:' + data[range].ref3[2] + '%'"></div></div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-2.5 text-[11px] font-semibold tracking-wider text-muted uppercase">Devices</div>
                                    <div class="space-y-2.5 text-xs">
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2"><span>Mobile</span><span class="font-mono">62%</span></div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full w-[62%] rounded-full bg-ink"></div></div>
                                        </div>
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2"><span>Desktop</span><span class="font-mono">33%</span></div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full w-[33%] rounded-full bg-ink/70"></div></div>
                                        </div>
                                        <div>
                                            <div class="mb-1 flex justify-between font-medium text-ink-2"><span>Tablet</span><span class="font-mono">5%</span></div>
                                            <div class="h-1.5 overflow-hidden rounded-full bg-sand"><div class="h-full w-[5%] rounded-full bg-ink/40"></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         CLOSING CTA BAND
         ===================================================================== --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-5 sm:px-6">
            <div class="relative overflow-hidden rounded-3xl border border-line bg-ivory px-6 py-12 text-center shadow-warm-md sm:px-12">
                <div class="shortly-sunlit pointer-events-none absolute inset-0 opacity-70"></div>
                <div class="relative">
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                        Ready to keep your links <span class="italic text-terracotta">short &amp; sharp?</span>
                    </h2>
                    <p class="mx-auto mt-3 max-w-lg text-sm text-muted sm:text-base">
                        Start for free as a guest above, or sign up in 10 seconds to save your links and unlock full click analytics.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                        <a href="{{ route('register') }}" class="inline-flex h-11 items-center gap-2 rounded-xl bg-terracotta px-6 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover">
                            Create free account
                        </a>
                        <a href="{{ route('feedback') }}" class="inline-flex h-11 items-center rounded-xl border border-line bg-cream px-5 text-sm font-semibold text-ink transition-colors hover:border-line-strong hover:bg-sand">
                            Share feedback
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
