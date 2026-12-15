@php
    $shortUrl = url('/' . $link->code);
    $isExpired = $link->expires_at && $link->expires_at->isPast();

    // Build SVG polyline & area path from $timeline buckets
    $count = count($timeline);
    $maxVal = max(1, ...array_column($timeline, 'count'));
    $svgW = 640;
    $svgH = 150;
    $padX = 14;
    $padY = 16;
    $points = [];
    foreach ($timeline as $i => $bucket) {
        $x = $count > 1
            ? $padX + ($i / ($count - 1)) * ($svgW - $padX * 2)
            : $svgW / 2;
        $y = ($svgH - $padY) - (($bucket['count'] / $maxVal) * ($svgH - $padY * 2));
        $points[] = [
            'x' => round($x, 1),
            'y' => round($y, 1),
            'label' => $bucket['label'],
            'count' => $bucket['count'],
        ];
    }
    $linePath = collect($points)
        ->map(fn ($p, $idx) => ($idx === 0 ? 'M ' : 'L ') . "{$p['x']} {$p['y']}")
        ->implode(' ');
    $areaPath = $count > 0
        ? $linePath . " L {$points[$count - 1]['x']} " . ($svgH - $padY) . " L {$points[0]['x']} " . ($svgH - $padY) . ' Z'
        : '';
@endphp

<div
    x-data="{
        copied: false,
        copy(url) {
            navigator.clipboard?.writeText(url);
            this.copied = true;
            setTimeout(() => this.copied = false, 1600);
        }
    }"
>
    {{-- Breadcrumb --}}
    <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted transition-colors hover:text-ink">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        <span>Back to My Links</span>
    </a>

    {{-- Header --}}
    <div class="mt-4 flex flex-col justify-between gap-4 rounded-2xl border border-line bg-ivory p-5 shadow-warm-sm sm:flex-row sm:items-center sm:p-6">
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ $shortUrl }}"
                    target="_blank"
                    rel="noreferrer"
                    class="group inline-flex items-center gap-1.5 font-mono text-lg font-semibold text-ink transition-colors hover:text-terracotta-ink sm:text-xl"
                >
                    <span>{{ parse_url($shortUrl, PHP_URL_HOST) }}/{{ $link->code }}</span>
                    <svg class="h-4 w-4 text-muted transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-terracotta-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>

                @if ($isExpired)
                    <span class="rounded-full bg-crimson-soft px-2.5 py-0.5 text-xs font-semibold text-crimson">Expired</span>
                @elseif (! $link->is_active)
                    <span class="rounded-full bg-sand px-2.5 py-0.5 text-xs font-semibold text-muted">Paused</span>
                @else
                    <span class="rounded-full bg-forest-soft px-2.5 py-0.5 text-xs font-semibold text-forest">Active</span>
                @endif
            </div>

            <p class="mt-1.5 truncate text-xs text-muted" title="{{ $link->target_url }}">
                {{ $link->target_url }}
            </p>

            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-muted">
                <span>Created {{ $link->created_at->format('M j, Y') }}</span>
                <span>&middot;</span>
                <span>Lifetime clicks: <strong class="font-mono text-ink">{{ number_format($link->clicks_count) }}</strong></span>
                @if ($link->expires_at)
                    <span>&middot;</span>
                    <span>{{ $isExpired ? 'Expired' : 'Expires' }} {{ $link->expires_at->format('M j, Y · H:i') }}</span>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
            <button
                type="button"
                @click="copy(@js($shortUrl))"
                :class="copied ? 'border-forest bg-forest text-ivory' : 'border-ink bg-ink text-ivory hover:bg-ink/90'"
                class="inline-flex h-9 items-center gap-1.5 rounded-xl border px-3.5 text-xs font-semibold transition-colors"
            >
                <span x-text="copied ? 'Copied' : 'Copy link'"></span>
            </button>

            <button
                type="button"
                wire:click="toggleActive"
                class="inline-flex h-9 items-center rounded-xl border border-line bg-cream px-3.5 text-xs font-semibold text-ink-2 transition-colors hover:border-line-strong hover:bg-sand hover:text-ink"
            >
                {{ $link->is_active ? 'Pause' : 'Resume' }}
            </button>

            <button
                type="button"
                wire:click="deleteLink"
                wire:confirm="Delete /{{ $link->code }} and all of its click history?"
                class="inline-flex h-9 items-center rounded-xl border border-line bg-cream px-3.5 text-xs font-semibold text-muted transition-colors hover:border-crimson/40 hover:bg-crimson-soft hover:text-crimson"
            >
                Delete
            </button>
        </div>
    </div>

    {{-- Range Filter Bar --}}
    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-display text-xl font-semibold text-ink">Click Telemetry</h2>

        <div class="inline-flex rounded-xl border border-line bg-ivory p-1 text-xs shadow-warm-sm">
            @foreach (['24h' => '24h', '7d' => '7 days', '30d' => '30 days', 'all' => 'All time'] as $key => $label)
                <button
                    type="button"
                    wire:click="setRange('{{ $key }}')"
                    class="rounded-lg px-3 py-1 font-semibold transition-colors {{ $range === $key ? 'bg-ink text-ivory' : 'text-muted hover:text-ink' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <div class="mt-4 grid grid-cols-2 gap-3.5 lg:grid-cols-4">
        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Clicks ({{ $range }})</div>
            <div class="mt-2 font-mono text-2xl font-semibold text-terracotta-ink sm:text-3xl">{{ number_format($totalInRange) }}</div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Unique Visitors</div>
            <div class="mt-2 font-mono text-2xl font-semibold text-ink sm:text-3xl">{{ number_format($uniqueVisitors) }}</div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Top Referrer</div>
            <div class="mt-2 truncate font-mono text-lg font-semibold text-ink sm:text-xl" title="{{ $topReferrer }}">{{ $topReferrer }}</div>
        </div>

        <div class="rounded-2xl border border-line bg-ivory p-4 shadow-warm-sm sm:p-5">
            <div class="text-xs font-medium text-muted">Top Device</div>
            <div class="mt-2 font-mono text-lg font-semibold text-ink sm:text-xl">{{ $topDevice }}</div>
        </div>
    </div>

    {{-- Clicks Over Time Chart --}}
    <div class="mt-5 rounded-2xl border border-line bg-ivory p-5 shadow-warm-sm sm:p-6">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-ink">Clicks over time</h3>
                <p class="text-xs text-muted">{{ $range === '24h' ? 'Hourly breakdown over the last 24 hours' : 'Daily click volume' }}</p>
            </div>
            <span class="font-mono text-xs text-muted">Peak: <strong class="text-ink">{{ $totalInRange > 0 ? $maxVal : 0 }}</strong></span>
        </div>

        @if ($totalInRange === 0)
            <div class="mt-5 flex h-40 items-center justify-center rounded-xl border border-dashed border-line bg-cream/60 text-xs text-muted">
                No clicks recorded in this time window yet. Share your link to start seeing telemetry.
            </div>
        @else
            <div class="mt-5 rounded-xl border border-line bg-cream/55 p-4">
                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="h-40 w-full overflow-visible" fill="none">
                    <path d="{{ $areaPath }}" fill="#D95D39" fill-opacity="0.12" />
                    <path d="{{ $linePath }}" stroke="#D95D39" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                    @foreach ($points as $p)
                        @if ($p['count'] > 0)
                            <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="3.5" fill="#FFFDF9" stroke="#D95D39" stroke-width="2">
                                <title>{{ $p['label'] }}: {{ $p['count'] }} {{ Str::plural('click', $p['count']) }}</title>
                            </circle>
                        @endif
                    @endforeach
                </svg>

                <div class="mt-2 flex items-center justify-between font-mono text-[11px] text-muted">
                    <span>{{ $timeline[0]['label'] ?? '' }}</span>
                    <span>{{ $timeline[(int) floor(count($timeline) / 2)]['label'] ?? '' }}</span>
                    <span>{{ $timeline[count($timeline) - 1]['label'] ?? '' }}</span>
                </div>
            </div>
        @endif
    </div>

    {{-- Breakdowns Grid --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        {{-- Top Referrers --}}
        <div class="rounded-2xl border border-line bg-ivory p-5 shadow-warm-sm">
            <h3 class="text-sm font-semibold text-ink">Top Referrers</h3>
            <div class="mt-4 space-y-3">
                @forelse ($referrers as $row)
                    @php $pct = $totalInRange > 0 ? round(($row->total / $totalInRange) * 100) : 0; @endphp
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                            <span class="truncate font-medium text-ink-2">{{ $row->label }}</span>
                            <span class="shrink-0 font-mono text-muted">{{ number_format($row->total) }} <span class="text-[11px]">({{ $pct }}%)</span></span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-sand">
                            <div class="h-full rounded-full bg-terracotta" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-muted">No referrer data yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Devices --}}
        <div class="rounded-2xl border border-line bg-ivory p-5 shadow-warm-sm">
            <h3 class="text-sm font-semibold text-ink">Devices</h3>
            <div class="mt-4 space-y-3">
                @forelse ($devices as $row)
                    @php $pct = $totalInRange > 0 ? round(($row->total / $totalInRange) * 100) : 0; @endphp
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                            <span class="font-medium text-ink-2 capitalize">{{ $row->label }}</span>
                            <span class="font-mono text-muted">{{ number_format($row->total) }} <span class="text-[11px]">({{ $pct }}%)</span></span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-sand">
                            <div class="h-full rounded-full bg-ink" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-muted">No device data yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Countries --}}
        <div class="rounded-2xl border border-line bg-ivory p-5 shadow-warm-sm">
            <h3 class="text-sm font-semibold text-ink">Countries</h3>
            <div class="mt-4 space-y-3">
                @forelse ($countries as $row)
                    @php $pct = $totalInRange > 0 ? round(($row->total / $totalInRange) * 100) : 0; @endphp
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                            <span class="truncate font-medium text-ink-2">{{ $row->label }}</span>
                            <span class="shrink-0 font-mono text-muted">{{ number_format($row->total) }} <span class="text-[11px]">({{ $pct }}%)</span></span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-sand">
                            <div class="h-full rounded-full bg-forest" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-muted">No country data yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Clicks Log --}}
    <div class="mt-5 overflow-hidden rounded-2xl border border-line bg-ivory shadow-warm-sm">
        <div class="border-b border-line bg-cream/60 px-5 py-3.5">
            <h3 class="text-sm font-semibold text-ink">Recent Clicks</h3>
        </div>

        @if ($recentClicks->isEmpty())
            <p class="px-5 py-10 text-center text-xs text-muted">No clicks recorded yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-line bg-cream/40 font-mono text-[11px] text-muted uppercase">
                        <tr>
                            <th class="px-5 py-2.5 font-medium">Time</th>
                            <th class="px-5 py-2.5 font-medium">Referrer</th>
                            <th class="px-5 py-2.5 font-medium">Device</th>
                            <th class="px-5 py-2.5 font-medium">Country</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-ink-2">
                        @foreach ($recentClicks as $click)
                            <tr class="hover:bg-cream/50">
                                <td class="whitespace-nowrap px-5 py-3 font-mono text-[11px] text-muted">
                                    {{ $click->clicked_at->diffForHumans() }}
                                </td>
                                <td class="px-5 py-3 font-medium text-ink">
                                    {{ $click->referer_host ?: 'Direct / None' }}
                                </td>
                                <td class="px-5 py-3 capitalize">
                                    <span class="rounded-md bg-sand px-2 py-0.5 font-mono text-[11px] text-ink-2">{{ $click->device }}</span>
                                </td>
                                <td class="px-5 py-3 text-muted">
                                    {{ $click->country ?: 'Unknown' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
