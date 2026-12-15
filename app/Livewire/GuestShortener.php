<?php

namespace App\Livewire;

use App\Models\Link;
use Livewire\Component;
use Illuminate\Support\Facades\RateLimiter;

class GuestShortener extends Component
{
    public string   $target_url = '';
    public ?string $expires_at = null;
    public string   $code = '';
    public ?string  $shortUrl = null;

    public function shorten(): void
    {
        $key = 'guest-shorten:' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->addError('target_url', "Too many attempts. Please try again in {$seconds} seconds.");
            return;
        }

        RateLimiter::hit($key, 60);

        $validated = $this->validate([
            'target_url' => 'required|max:2000|url',
            'expires_at' => 'nullable|date|after_or_equal:now',
            'code' => 'nullable|string|unique:links,code|alpha_dash|min:6|max:20',
        ]);

        if (blank($validated['code'] ?? null)) {
            $validated['code'] = Link::generateUniqueCode();
        }

        $link = Link::create([
            'user_id'    => null,
            'code'       => $validated['code'],
            'target_url' => $validated['target_url'],
            'expires_at' => $validated['expires_at'] ?: null,
        ]);

        $this->shortUrl = url("/{$link->code}");
    }

    public function render()
    {
        return view('livewire.guest-shortener');
    }
}
