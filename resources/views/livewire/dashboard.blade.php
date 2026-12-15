<div
    x-data="{
        copiedId: null,
        copyLink(id, url) {
            navigator.clipboard?.writeText(url);
            this.copiedId = id;
            setTimeout(() => { if (this.copiedId === id) this.copiedId = null }, 1600);
        }
    }"
    @keydown.escape.window="$wire.set('showModal', false)"
>
    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Overview</p>
            <h1 class="mt-1 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                Your <span class="italic text-terracotta">Links</span>
            </h1>
            <p class="mt-1 text-sm text-muted">
                Create custom slugs, pause or expire links, and track every click.
            </p>
        </div>

        <button
            type="button"
            wire:click="openCreateModal"
            class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl bg-terracotta px-4 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            <span>New Short Link</span>
        </button>
    </div>

    {{-- KPI Summary Row --}}
    <div class="mt-7 grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Total Links</div>
            <div class="mt-2 font-mono text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                {{ number_format($stats['total_links']) }}
            </div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="flex items-center justify-between text-xs font-medium text-muted">
                <span>Active</span>
                <span class="h-2 w-2 rounded-full bg-forest"></span>
            </div>
            <div class="mt-2 font-mono text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                {{ number_format($stats['active_links']) }}
            </div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Total Clicks</div>
            <div class="mt-2 font-mono text-2xl font-semibold tracking-tight text-terracotta-ink sm:text-3xl">
                {{ number_format($stats['total_clicks']) }}
            </div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Paused</div>
            <div class="mt-2 font-mono text-2xl font-semibold tracking-tight text-ink-2 sm:text-3xl">
                {{ number_format($stats['paused_links']) }}
            </div>
        </div>
    </div>

    {{-- Links Panel --}}
    <div class="mt-7 overflow-hidden rounded-2xl border border-line bg-ivory shadow-warm-sm">
        {{-- Search & Filter Toolbar --}}
        <div class="flex flex-col justify-between gap-3 border-b border-line bg-cream/60 px-4 py-3.5 sm:flex-row sm:items-center sm:px-5">
            <div class="relative w-full sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input
                    type="search"
                    wire:model.live.debounce.250ms="search"
                    placeholder="Search slug or destination..."
                    class="h-9 w-full rounded-xl border border-line bg-ivory pr-3 pl-9 text-xs text-ink placeholder:text-muted/80 focus:border-terracotta focus:ring-4 focus:ring-terracotta-soft focus:outline-none"
                />
            </div>

            <div class="inline-flex self-start rounded-xl border border-line bg-ivory p-1 text-xs sm:self-auto">
                @foreach (['all' => 'All', 'active' => 'Active', 'paused' => 'Paused', 'expired' => 'Expired'] as $key => $label)
                    <button
                        type="button"
                        wire:click="$set('filter', '{{ $key }}')"
                        class="rounded-lg px-3 py-1 font-semibold transition-colors {{ $filter === $key ? 'bg-ink text-ivory' : 'text-muted hover:text-ink' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Links List --}}
        @if ($links->isEmpty())
            <div class="px-6 py-14 text-center">
                <div class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-line bg-cream text-terracotta-ink">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                    </svg>
                </div>

                @if ($search !== '' || $filter !== 'all')
                    <h2 class="mt-4 font-display text-xl font-semibold text-ink">No matching links</h2>
                    <p class="mt-1 text-sm text-muted">Try clearing your search or switching back to All links.</p>
                    <button
                        type="button"
                        wire:click="$set('search', ''); $set('filter', 'all')"
                        class="mt-5 inline-flex h-9 items-center rounded-xl border border-line bg-cream px-4 text-xs font-semibold text-ink transition-colors hover:bg-sand"
                    >
                        Reset filters
                    </button>
                @else
                    <h2 class="mt-4 font-display text-xl font-semibold text-ink">Create your first short link</h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-muted">
                        Shorten any URL with a custom alias and start tracking clicks, referrers, and devices.
                    </p>
                    <button
                        type="button"
                        wire:click="openCreateModal"
                        class="mt-5 inline-flex h-10 items-center gap-2 rounded-xl bg-terracotta px-5 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        <span>New Short Link</span>
                    </button>
                @endif
            </div>
        @else
            <div class="divide-y divide-line">
                @foreach ($links as $link)
                    @php
                        $shortUrl = url('/' . $link->code);
                        $isExpired = $link->expires_at && $link->expires_at->isPast();
                        $isExpiringSoon = $link->expires_at && ! $isExpired && $link->expires_at->diffInDays(now()) <= 3;
                    @endphp

                    <div wire:key="link-{{ $link->id }}" class="flex flex-col justify-between gap-4 px-4 py-4 transition-colors hover:bg-cream/65 sm:flex-row sm:items-center sm:px-5">
                        {{-- Left: Short URL + Status + Destination --}}
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ $shortUrl }}"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="group inline-flex items-center gap-1 font-mono text-sm font-semibold text-ink transition-colors hover:text-terracotta-ink"
                                >
                                    <span>{{ parse_url($shortUrl, PHP_URL_HOST) }}/{{ $link->code }}</span>
                                    <svg class="h-3.5 w-3.5 text-muted transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-terracotta-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                                </a>

                                @if ($isExpired)
                                    <span class="rounded-full bg-crimson-soft px-2 py-0.5 text-[11px] font-semibold text-crimson">Expired</span>
                                @elseif (! $link->is_active)
                                    <span class="rounded-full bg-sand px-2 py-0.5 text-[11px] font-semibold text-muted">Paused</span>
                                @elseif ($isExpiringSoon)
                                    <span class="rounded-full bg-amber-soft px-2 py-0.5 text-[11px] font-semibold text-amber-ink">Expires {{ $link->expires_at->diffForHumans() }}</span>
                                @else
                                    <span class="rounded-full bg-forest-soft px-2 py-0.5 text-[11px] font-semibold text-forest">Active</span>
                                @endif
                            </div>

                            <p class="mt-1 truncate text-xs text-muted" title="{{ $link->target_url }}">
                                {{ $link->target_url }}
                            </p>

                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-muted/90">
                                <span>Created {{ $link->created_at->diffForHumans() }}</span>
                                @if ($link->expires_at)
                                    <span>&middot;</span>
                                    <span>{{ $isExpired ? 'Expired' : 'Expires' }} {{ $link->expires_at->format('M j, Y · H:i') }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Right: Clicks + Actions --}}
                        <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
                            <span class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-sand/80 px-2.5 font-mono text-xs font-semibold text-ink-2">
                                <svg class="h-3.5 w-3.5 text-terracotta-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                                {{ number_format($link->clicks_count) }}
                            </span>

                            <button
                                type="button"
                                @click="copyLink({{ $link->id }}, @js($shortUrl))"
                                :class="copiedId === {{ $link->id }} ? 'border-forest bg-forest text-ivory' : 'border-line bg-cream text-ink hover:border-line-strong hover:bg-sand'"
                                class="inline-flex h-8 items-center gap-1 rounded-lg border px-2.5 text-xs font-semibold transition-colors"
                            >
                                <span x-text="copiedId === {{ $link->id }} ? 'Copied' : 'Copy'"></span>
                            </button>

                            @if (Route::has('links.show'))
                                <a
                                    href="{{ route('links.show', $link->code) }}"
                                    wire:navigate
                                    class="inline-flex h-8 items-center rounded-lg border border-line bg-cream px-2.5 text-xs font-semibold text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
                                >
                                    Analytics
                                </a>
                            @endif

                            <button
                                type="button"
                                wire:click="toggleActive({{ $link->id }})"
                                title="{{ $link->is_active ? 'Pause link' : 'Activate link' }}"
                                class="inline-flex h-8 items-center rounded-lg border border-line bg-cream px-2.5 text-xs font-semibold text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
                            >
                                {{ $link->is_active ? 'Pause' : 'Resume' }}
                            </button>

                            <button
                                type="button"
                                wire:click="openEditModal({{ $link->id }})"
                                title="Edit link"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-cream text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                            </button>

                            <button
                                type="button"
                                wire:click="deleteLink({{ $link->id }})"
                                wire:confirm="Delete /{{ $link->code }} and all of its click history?"
                                title="Delete link"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-cream text-muted transition-colors hover:border-crimson/40 hover:bg-crimson-soft hover:text-crimson"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Create / Edit Link Modal --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink/40 p-4 backdrop-blur-[2px]"
            wire:click.self="$set('showModal', false)"
        >
            <div class="w-full max-w-lg rounded-2xl border border-line bg-ivory p-6 shadow-warm-lg sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">
                            {{ $editingLinkId ? 'Edit short link' : 'Create short link' }}
                        </h2>
                        <p class="mt-1 text-xs text-muted">
                            {{ $editingLinkId ? 'Update the destination URL, custom alias, or expiration.' : 'Paste a destination URL and optionally set a custom slug or expiry.' }}
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="$set('showModal', false)"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-sand hover:text-ink"
                        aria-label="Close modal"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save" class="mt-5 space-y-4" novalidate>
                    <div>
                        <label for="modal-target-url" class="mb-1.5 block text-xs font-semibold text-ink-2">Destination URL</label>
                        <input
                            id="modal-target-url"
                            type="url"
                            wire:model="target_url"
                            placeholder="https://example.com/your-long-url"
                            class="h-11 w-full rounded-xl border bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('target_url') ? 'border-crimson' : 'border-line' }}"
                        />
                        @error('target_url')
                            <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="modal-code" class="mb-1.5 block text-xs font-semibold text-ink-2">
                                Custom alias <span class="font-normal text-muted">(optional)</span>
                            </label>
                            <div class="flex h-10 overflow-hidden rounded-xl border bg-cream focus-within:border-terracotta focus-within:bg-ivory focus-within:ring-4 focus-within:ring-terracotta-soft {{ $errors->has('code') ? 'border-crimson' : 'border-line' }}">
                                <span class="flex items-center border-r border-line bg-sand/70 px-2.5 font-mono text-xs text-muted">/</span>
                                <input
                                    id="modal-code"
                                    type="text"
                                    wire:model="code"
                                    placeholder="launch-26"
                                    class="w-full bg-transparent px-3 font-mono text-xs text-ink placeholder:text-muted/70 focus:outline-none"
                                />
                            </div>
                            @error('code')
                                <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="modal-expiry" class="mb-1.5 block text-xs font-semibold text-ink-2">
                                Expires at <span class="font-normal text-muted">(optional)</span>
                            </label>
                            <input
                                id="modal-expiry"
                                type="datetime-local"
                                wire:model="expires_at"
                                class="h-10 w-full rounded-xl border bg-cream px-3 text-xs text-ink focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('expires_at') ? 'border-crimson' : 'border-line' }}"
                            />
                            @error('expires_at')
                                <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 border-t border-line pt-4">
                        <button
                            type="button"
                            wire:click="$set('showModal', false)"
                            class="inline-flex h-10 items-center rounded-xl border border-line bg-cream px-4 text-xs font-semibold text-ink-2 transition-colors hover:bg-sand hover:text-ink"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="inline-flex h-10 items-center gap-2 rounded-xl bg-terracotta px-5 text-xs font-semibold text-ivory shadow-terracotta transition-all hover:bg-terracotta-hover disabled:opacity-70"
                        >
                            <span wire:loading.remove wire:target="save">{{ $editingLinkId ? 'Save changes' : 'Create link' }}</span>
                            <span wire:loading wire:target="save">Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
