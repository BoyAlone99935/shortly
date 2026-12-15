<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Jobs\RecordLinkClick;

class RedirectController extends Controller
{
    public function redirect(Request $request, string $code)
    {
        $link = Link::where('code', $code)->first();

        if (!$link || !$link->is_active || $link->expires_at?->isPast()) {
            abort(404);
        } else {
            RecordLinkClick::dispatch(
                linkId: $link->id,
                ip: $request->ip(),
                referer: $request->header('referer'),
                userAgent: $request->userAgent(),
                clickedAt: now()
            );
            return redirect()->away($link->target_url);
        }
    }
}
