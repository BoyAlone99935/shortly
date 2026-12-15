@extends('layouts.public', [
    'title' => 'Feedback — Shortly',
    'description' => 'Report a bug, request a feature, or share ideas to make Shortly better.',
])

@section('content')
    <section class="relative overflow-hidden py-14 sm:py-20">
        <div class="shortly-sunlit pointer-events-none absolute inset-0 opacity-65"></div>

        <div class="relative mx-auto max-w-2xl px-5 sm:px-6">
            <p class="font-mono text-xs font-semibold tracking-wider text-terracotta-ink uppercase">Feedback</p>
            <h1 class="mt-2 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                Help shape <span class="italic text-terracotta">Shortly.</span>
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-muted sm:text-base">
                Spotted a bug, want a new analytics breakdown, or have an idea? Drop a quick note below or reach out directly on
                <a href="https://x.com/kingsleyxop" target="_blank" rel="noreferrer" class="font-semibold text-terracotta-ink underline-offset-4 hover:underline">X (@kingsleyxop)</a>.
            </p>

            <div
                x-data="{
                    category: 'Feature Request',
                    email: '',
                    message: '',
                    submitted: false,
                    submit() {
                        if (!this.message.trim()) return;
                        this.submitted = true;
                    }
                }"
                class="mt-8 rounded-2xl border border-line bg-ivory p-6 shadow-warm-md sm:p-8"
            >
                <template x-if="!submitted">
                    <form @submit.prevent="submit" class="space-y-5">
                        <div>
                            <label class="mb-2 block text-xs font-semibold text-ink-2">Category</label>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="item in ['Feature Request', 'Bug Report', 'General']" :key="item">
                                    <button
                                        type="button"
                                        @click="category = item"
                                        :class="category === item
                                            ? 'border-terracotta bg-terracotta-soft text-terracotta-ink'
                                            : 'border-line bg-cream text-ink-2 hover:border-line-strong hover:bg-sand'"
                                        class="rounded-xl border px-3.5 py-2 text-xs font-semibold transition-colors"
                                        x-text="item"
                                    ></button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label for="fb-email" class="mb-1.5 block text-xs font-semibold text-ink-2">
                                Email <span class="font-normal text-muted">(optional, if you'd like a reply)</span>
                            </label>
                            <input
                                id="fb-email"
                                type="email"
                                x-model="email"
                                placeholder="you@example.com"
                                class="h-11 w-full rounded-xl border border-line bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none"
                            />
                        </div>

                        <div>
                            <label for="fb-message" class="mb-1.5 block text-xs font-semibold text-ink-2">Your message</label>
                            <textarea
                                id="fb-message"
                                rows="5"
                                required
                                x-model="message"
                                placeholder="Tell us what's working well or what we should build next..."
                                class="w-full rounded-xl border border-line bg-cream p-3.5 text-sm text-ink placeholder:text-muted/75 focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none"
                            ></textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <span class="text-xs text-muted">Or open an issue on <a href="https://github.com/BoyAlone99935" target="_blank" rel="noreferrer" class="font-medium text-ink underline-offset-2 hover:underline">GitHub</a>.</span>
                            <button
                                type="submit"
                                class="inline-flex h-11 items-center gap-2 rounded-xl bg-terracotta px-6 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover"
                            >
                                Send feedback
                            </button>
                        </div>
                    </form>
                </template>

                <template x-if="submitted">
                    <div class="py-6 text-center">
                        <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-forest-soft text-forest">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <h2 class="mt-4 font-display text-2xl font-semibold text-ink">Thanks for the note!</h2>
                        <p class="mx-auto mt-2 max-w-sm text-sm text-muted">
                            Appreciate you taking a moment to share feedback on Shortly.
                        </p>
                        <button
                            type="button"
                            @click="submitted = false; message = ''"
                            class="mt-6 inline-flex h-10 items-center rounded-xl border border-line bg-cream px-4 text-xs font-semibold text-ink transition-colors hover:bg-sand"
                        >
                            Send another note
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </section>
@endsection
