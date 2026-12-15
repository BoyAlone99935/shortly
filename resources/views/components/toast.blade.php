<div
    x-data="{
        show: {{ session()->has('status') ? 'true' : 'false' }},
        message: @js(session('status', '')),
        type: 'success',
        timer: null,
        open(msg, type = 'success') {
            this.message = msg;
            this.type = type;
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.show = false }, 3600);
        }
    }"
    x-on:toast.window="open($event.detail.message ?? $event.detail, $event.detail.type ?? 'success')"
    x-init="if (show) { timer = setTimeout(() => show = false, 3600) }"
    x-show="show"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed right-5 bottom-5 z-50 max-w-sm"
>
    <div class="flex items-center gap-3 rounded-xl border border-line bg-ivory px-4 py-3 text-sm text-ink shadow-warm-md">
        <span
            class="h-2.5 w-2.5 shrink-0 rounded-full"
            :class="type === 'error' ? 'bg-crimson' : 'bg-forest'"
        ></span>
        <span x-text="message" class="font-medium"></span>
        <button type="button" @click="show = false" class="ml-1 text-muted transition-colors hover:text-ink" aria-label="Dismiss">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>
</div>
