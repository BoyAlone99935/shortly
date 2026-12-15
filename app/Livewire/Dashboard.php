<?php

namespace App\Livewire;

use App\Models\Link;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard — Shortly')]
class Dashboard extends Component
{
    public string $search = '';
    public string $filter = 'all';
    public bool $showModal = false;
    public ?int $editingLinkId = null;
    public string $target_url = '';
    public string $code = '';
    public ?string $expires_at = null;

    public function openCreateModal(): void
    {
        $this->editingLinkId = null;
        $this->resetValidation();
        $this->reset(['target_url', 'code', 'expires_at']);
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $this->resetValidation();
        $link = Auth::user()->links()->findOrFail($id);

        $this->editingLinkId = $link->id;
        $this->target_url = $link->target_url;
        $this->code = $link->code;
        $this->expires_at = $link->expires_at?->format('Y-m-d\TH:i');
        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'target_url' => ['required', 'url', 'max:2000'],
            'code' => [
                'nullable',
                'string',
                'alpha_dash',
                'min:3',
                'max:20',
                Rule::unique('links', 'code')->ignore($this->editingLinkId),
                Rule::notIn(['login', 'register', 'logout', 'dashboard', 'links', 'feedback', 'privacy', 'terms', 'cron']),
            ],
            'expires_at' => ['nullable', 'date'],
        ]);

        if (blank($validated['code'] ?? null)) {
            $validated['code'] = Link::generateUniqueCode();
        }

        $validated['expires_at'] = $validated['expires_at'] ?: null;

        $user = Auth::user();
        $wasEditing = (bool) $this->editingLinkId;

        if ($this->editingLinkId) {
            $user->links()->findOrFail($this->editingLinkId)->update($validated);
        } else {
            $user->links()->create($validated);
        }

        $this->showModal = false;
        $this->reset(['editingLinkId', 'target_url', 'code', 'expires_at']);
        $this->dispatch('toast', message: $wasEditing ? 'Link updated.' : 'Short link created.');
    }

    public function toggleActive(int $id): void
    {
        $link = Auth::user()->links()->findOrFail($id);
        $link->update(['is_active' => ! $link->is_active]);

        $this->dispatch('toast', message: $link->is_active ? 'Link activated.' : 'Link paused.');
    }

    public function deleteLink(int $id): void
    {
        $link = Auth::user()->links()->findOrFail($id);
        $link->delete();

        $this->dispatch('toast', message: 'Link deleted.');
    }

    public function render()
    {
        $user = Auth::user();
        $query = $user->links();

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('code', 'like', "%{$this->search}%")
                    ->orWhere('target_url', 'like', "%{$this->search}%");
            });
        }

        if ($this->filter === 'active') {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                });
        } elseif ($this->filter === 'paused') {
            $query->where('is_active', false);
        } elseif ($this->filter === 'expired') {
            $query->whereNotNull('expires_at')
                ->where('expires_at', '<=', now());
        }

        $links = $query->latest()->get();

        $activeCount = $user->links()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        $stats = [
            'total_links'  => $user->links()->count(),
            'active_links' => $activeCount,
            'total_clicks' => (int) $user->links()->sum('clicks_count'),
            'paused_links' => $user->links()->where('is_active', false)->count(),
        ];

        return view('livewire.dashboard', [
            'links' => $links,
            'stats' => $stats,
        ]);
    }
}
