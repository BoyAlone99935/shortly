@extends('layouts.app', ['title' => 'Dashboard — Shortly'])

@section('content')
    <div class="rounded-2xl border border-line bg-ivory p-8 shadow-warm-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Signed in</p>
                <h1 class="mt-1 font-display text-3xl font-semibold tracking-tight text-ink">
                    Welcome, <span class="italic text-terracotta">{{ auth()->user()->name }}</span>
                </h1>
                <p class="mt-1.5 text-sm text-muted">
                    Auth is wired up cleanly! Once you create your Dashboard Livewire component, we'll drop your full Links table &amp; KPI cards right here.
                </p>
            </div>

            <a href="{{ route('home') }}" class="inline-flex h-10 items-center rounded-xl border border-line bg-cream px-4 text-sm font-semibold text-ink transition-colors hover:bg-sand">
                Back to landing
            </a>
        </div>
    </div>
@endsection
