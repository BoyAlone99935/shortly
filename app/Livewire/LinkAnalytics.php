<?php

namespace App\Livewire;

use App\Models\Link;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Link Analytics — Shortly')]
class LinkAnalytics extends Component
{
    public Link $link;
    public string $range = '7d';

    public function mount(Link $link): void
    {
        abort_if($link->user_id !== Auth::id(), 403);
        $this->link = $link;
    }

    public function setRange(string $range): void
    {
        if (in_array($range, ['24h', '7d', '30d', 'all'], true)) {
            $this->range = $range;
        }
    }

    public function toggleActive(): void
    {
        $this->link->update(['is_active' => ! $this->link->is_active]);
        $this->link->refresh();

        $this->dispatch('toast', message: $this->link->is_active ? 'Link activated.' : 'Link paused.');
    }

    public function deleteLink(): mixed
    {
        $this->link->delete();
        session()->flash('status', 'Link deleted.');

        return $this->redirectRoute('dashboard', navigate: true);
    }

    private function rangeStart(): ?Carbon
    {
        return match ($this->range) {
            '24h' => now()->subHours(24),
            '7d'  => now()->subDays(7),
            '30d' => now()->subDays(30),
            default => null,
        };
    }

    private function buildTimeline($clicks, ?Carbon $since): array
    {
        $buckets = [];

        if ($this->range === '24h') {
            $start = now()->subHours(23)->startOfHour();
            for ($i = 0; $i < 24; $i++) {
                $slot = $start->copy()->addHours($i);
                $buckets[$slot->format('Y-m-d H')] = [
                    'label' => $slot->format('H:00'),
                    'count' => 0,
                ];
            }
            foreach ($clicks as $click) {
                $key = Carbon::parse($click->clicked_at)->format('Y-m-d H');
                if (isset($buckets[$key])) {
                    $buckets[$key]['count']++;
                }
            }
        } else {
            $days = match ($this->range) {
                '7d'  => 7,
                '30d' => 30,
                default => 14,
            };
            $start = now()->subDays($days - 1)->startOfDay();
            for ($i = 0; $i < $days; $i++) {
                $slot = $start->copy()->addDays($i);
                $buckets[$slot->format('Y-m-d')] = [
                    'label' => $slot->format('M j'),
                    'count' => 0,
                ];
            }
            foreach ($clicks as $click) {
                $key = Carbon::parse($click->clicked_at)->format('Y-m-d');
                if (isset($buckets[$key])) {
                    $buckets[$key]['count']++;
                }
            }
        }

        return array_values($buckets);
    }

    public function render()
    {
        $since = $this->rangeStart();

        $baseQuery = $this->link->clicks();
        if ($since) {
            $baseQuery->where('clicked_at', '>=', $since);
        }

        $totalInRange = (clone $baseQuery)->count();
        $uniqueVisitors = (clone $baseQuery)->distinct('ip_hash')->count('ip_hash');

        $referrers = (clone $baseQuery)
            ->select(DB::raw("COALESCE(NULLIF(referer_host, ''), 'Direct / None') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $devices = (clone $baseQuery)
            ->select('device as label', DB::raw('COUNT(*) as total'))
            ->groupBy('device')
            ->orderByDesc('total')
            ->get();

        $countries = (clone $baseQuery)
            ->select(DB::raw("COALESCE(NULLIF(country, ''), 'Unknown') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $timelineClicks = (clone $baseQuery)->select('clicked_at')->get();
        $timeline = $this->buildTimeline($timelineClicks, $since);

        $recentClicks = (clone $baseQuery)
            ->latest('clicked_at')
            ->limit(12)
            ->get();

        return view('livewire.link-analytics', [
            'totalInRange'   => $totalInRange,
            'uniqueVisitors' => $uniqueVisitors,
            'topReferrer'    => $referrers->first()?->label ?? '—',
            'topDevice'      => $devices->first() ? ucfirst($devices->first()->label) : '—',
            'referrers'      => $referrers,
            'devices'        => $devices,
            'countries'      => $countries,
            'timeline'       => $timeline,
            'recentClicks'   => $recentClicks,
        ]);
    }
}
