<?php

namespace App\Jobs;

use App\Models\Link;
use App\Models\LinkClicks;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RecordLinkClick implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $linkId,
        public ?string $ip,
        public ?string $referer,
        public ?string $userAgent,
        public Carbon $clickedAt,
        public ?string $country = null,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $link = Link::find($this->linkId);

        if (! $link) {
            return;
        }

        LinkClicks::create([
            'link_id' => $link->id,
            'ip_hash' => hash('sha256', $this->ip ?? ''),
            'referer_host' => $this->extractRefererHost($this->referer),
            'device' => $this->detectDevice($this->userAgent),
            'country' => $this->country ?? $this->resolveCountry($this->ip),
            'clicked_at' => $this->clickedAt,
        ]);

        $link->increment('clicks_count');
    }

    private function extractRefererHost(?string $referer): ?string
    {
        if (blank($referer)) {
            return null;
        }

        $host = parse_url($referer, PHP_URL_HOST);

        return is_string($host) ? $host : null;
    }

    private function detectDevice(?string $userAgent): string
    {
        if (blank($userAgent)) {
            return 'desktop';
        }

        if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
            return 'tablet';
        }

        if (preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $userAgent)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private function resolveCountry(?string $ip): ?string
    {
        if (blank($ip) || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return null;
        }

        $cacheKey = "geoip:{$ip}";

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                'fields' => 'status,country',
            ]);

            if ($response->successful() && $response->json('status') === 'success') {
                $country = $response->json('country');

                if (is_string($country) && $country !== '') {
                    Cache::put($cacheKey, $country, now()->addDay());

                    return $country;
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }
}
