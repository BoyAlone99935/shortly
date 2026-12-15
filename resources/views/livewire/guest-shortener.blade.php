<div
    x-data="{
        showOptions: {{ ($errors->has('code') || $errors->has('expires_at') || filled($code) || filled($expires_at)) ? 'true' : 'false' }},
        copied: false,
        copyShortUrl(url) {
            if (!url) return;
            navigator.clipboard?.writeText(url);
            this.copied = true;
            setTimeout(() => this.copied = false, 1800);
        }
    }"
    class="mx-auto w-full max-w-2xl"
>
    <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-lg sm:p-5">
        <form wire:submit="shorten" novalidate>
            {{-- Primary URL Input + Terracotta Submit Button --}}
            <div class="flex flex-col gap-2.5 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                        </svg>
                    </span>
                    <input
                        type="url"
                        wire:model="target_url"
                        placeholder="Paste a long URL (https://example.com/your-very-long-link)"
                        autocomplete="off"
                        class="h-12 w-full rounded-xl border bg-cream pr-4 pl-10 text-sm text-ink placeholder:text-muted/80 transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('target_url') ? 'border-crimson focus:border-crimson focus:ring-crimson-soft' : 'border-line' }}"
                    />
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="shorten"
                    class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-terracotta px-6 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover disabled:pointer-events-none disabled:opacity-70"
                >
                    <svg wire:loading wire:target="shorten" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="shorten">Shorten URL</span>
                    <span wire:loading wire:target="shorten">Shortening...</span>
                </button>
            </div>

            @error('target_url')
                <p class="mt-2 flex items-center gap-1.5 text-left text-xs font-medium text-crimson">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror

            {{-- Expandable Options Trigger --}}
            <div class="mt-3.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                <button
                    type="button"
                    @click="showOptions = !showOptions"
                    class="inline-flex items-center gap-1.5 font-semibold text-ink-2 transition-colors hover:text-terracotta"
                >
                    <svg
                        class="h-3.5 w-3.5 transition-transform duration-200"
                        :class="showOptions ? 'rotate-45 text-terracotta' : ''"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    >
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span x-text="showOptions ? 'Hide custom alias & expiry' : 'Optional: custom alias & expiry date'"></span>
                </button>

                <span class="font-mono text-[11px] text-muted">Guest limit: 5 links / min</span>
            </div>

            {{-- Optional Custom Alias & Expiry Drawer --}}
            <div
                x-show="showOptions"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="mt-4 grid gap-3.5 border-t border-line pt-4 text-left sm:grid-cols-2"
            >
                <div>
                    <label for="guest-code" class="mb-1.5 block text-xs font-semibold text-ink-2">
                        Custom alias <span class="font-normal text-muted">(6–20 chars)</span>
                    </label>
                    <div class="flex h-10 overflow-hidden rounded-xl border bg-cream transition-all focus-within:border-terracotta focus-within:bg-ivory focus-within:ring-4 focus-within:ring-terracotta-soft {{ $errors->has('code') ? 'border-crimson' : 'border-line' }}">
                        <span class="flex items-center border-r border-line bg-sand/70 px-3 font-mono text-xs text-muted">
                            {{ parse_url(config('app.url'), PHP_URL_HOST) ?? 'shortly' }}/
                        </span>
                        <input
                            id="guest-code"
                            type="text"
                            wire:model="code"
                            placeholder="launch-26"
                            autocomplete="off"
                            class="w-full bg-transparent px-3 font-mono text-xs text-ink placeholder:text-muted/70 focus:outline-none"
                        />
                    </div>
                    @error('code')
                        <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="guest-expiry" class="mb-1.5 block text-xs font-semibold text-ink-2">
                        Expires at <span class="font-normal text-muted">(optional)</span>
                    </label>
                    <input
                        id="guest-expiry"
                        type="datetime-local"
                        wire:model="expires_at"
                        class="h-10 w-full rounded-xl border bg-cream px-3 text-xs text-ink transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('expires_at') ? 'border-crimson' : 'border-line' }}"
                    />
                    @error('expires_at')
                        <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </form>

        {{-- Instant Shortened Result Strip --}}
        @if ($shortUrl)
            <div class="mt-4 border-t border-line pt-4 text-left">
                <div class="flex flex-col gap-3 rounded-xl border border-line bg-cream px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-line bg-ivory text-forest shadow-warm-sm">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <div class="min-w-0">
                            <a
                                href="{{ $shortUrl }}"
                                target="_blank"
                                rel="noreferrer"
                                class="group inline-flex max-w-full items-center gap-1.5 font-mono text-sm font-semibold text-ink transition-colors hover:text-terracotta-ink"
                            >
                                <span class="truncate">{{ preg_replace('#^https?://#', '', $shortUrl) }}</span>
                                <svg class="h-3.5 w-3.5 shrink-0 text-muted transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-terracotta-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                            </a>
                            <p class="truncate text-xs text-muted">{{ $target_url }}</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="copyShortUrl(@js($shortUrl))"
                        :class="copied ? 'bg-forest text-ivory border-forest' : 'bg-ink text-ivory border-ink hover:bg-ink/90'"
                        class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg border px-3.5 text-xs font-semibold transition-colors"
                    >
                        <template x-if="!copied">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                Copy
                            </span>
                        </template>
                        <template x-if="copied">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                Copied
                            </span>
                        </template>
                    </button>
                </div>

                <div class="mt-2.5 flex items-center justify-between px-1 text-xs text-muted">
                    <span>Ready to share</span>
                    <a href="{{ route('register') }}" class="font-medium text-ink-2 transition-colors hover:text-terracotta-ink">
                        Track clicks &amp; referrers &rarr;
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
