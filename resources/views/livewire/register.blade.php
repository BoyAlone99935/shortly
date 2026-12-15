<div class="rounded-2xl border border-line bg-ivory p-7 shadow-warm-lg sm:p-8">
    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-sand/70 px-2.5 py-0.5 font-mono text-[11px] font-medium text-ink-2">
            Free account
        </span>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-ink">
            Own every <span class="italic text-terracotta">short link</span>
        </h1>
        <p class="mt-1.5 text-sm text-muted">
            Unlock click timelines, top referrers, device splits, and full link controls.
        </p>
    </div>

    <form wire:submit="register" class="space-y-4" novalidate>
        <div>
            <label for="reg-name" class="mb-1.5 block text-xs font-semibold text-ink-2">Full name</label>
            <input
                id="reg-name"
                type="text"
                wire:model="name"
                autocomplete="name"
                placeholder="Kingsley"
                class="h-11 w-full rounded-xl border bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('name') ? 'border-crimson focus:border-crimson focus:ring-crimson-soft' : 'border-line' }}"
            />
            @error('name')
                <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reg-email" class="mb-1.5 block text-xs font-semibold text-ink-2">Email address</label>
            <input
                id="reg-email"
                type="email"
                wire:model="email"
                autocomplete="email"
                placeholder="you@example.com"
                class="h-11 w-full rounded-xl border bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('email') ? 'border-crimson focus:border-crimson focus:ring-crimson-soft' : 'border-line' }}"
            />
            @error('email')
                <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reg-password" class="mb-1.5 block text-xs font-semibold text-ink-2">Password</label>
            <input
                id="reg-password"
                type="password"
                wire:model="password"
                autocomplete="new-password"
                placeholder="At least 8 characters"
                class="h-11 w-full rounded-xl border bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none {{ $errors->has('password') ? 'border-crimson focus:border-crimson focus:ring-crimson-soft' : 'border-line' }}"
            />
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reg-password-confirm" class="mb-1.5 block text-xs font-semibold text-ink-2">Confirm password</label>
            <input
                id="reg-password-confirm"
                type="password"
                wire:model="password_confirmation"
                autocomplete="new-password"
                placeholder="Repeat your password"
                class="h-11 w-full rounded-xl border border-line bg-cream px-3.5 text-sm text-ink placeholder:text-muted/75 transition-all focus:border-terracotta focus:bg-ivory focus:ring-4 focus:ring-terracotta-soft focus:outline-none"
            />
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="register"
            class="mt-2 inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-terracotta px-5 text-sm font-semibold text-ivory shadow-terracotta transition-all hover:-translate-y-px hover:bg-terracotta-hover disabled:pointer-events-none disabled:opacity-70"
        >
            <svg wire:loading wire:target="register" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"></path>
            </svg>
            <span wire:loading.remove wire:target="register">Create account</span>
            <span wire:loading wire:target="register">Creating account...</span>
        </button>

        <p class="text-center text-[11px] leading-relaxed text-muted">
            By signing up, you agree to our
            <a href="{{ route('terms') }}" class="underline hover:text-ink">Terms</a> and
            <a href="{{ route('privacy') }}" class="underline hover:text-ink">Privacy Policy</a>.
        </p>
    </form>

    <div class="mt-5 border-t border-line pt-5 text-center text-sm text-muted">
        Already have an account?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-terracotta-ink underline-offset-4 hover:underline">
            Sign in
        </a>
    </div>
</div>
