<?php

use App\Http\Controllers\RedirectController;
use App\Livewire\Dashboard;
use App\Livewire\LinkAnalytics;
use App\Livewire\Login;
use App\Livewire\Register;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/feedback', 'public.feedback')->name('feedback');
Route::view('/privacy', 'public.privacy')->name('privacy');
Route::view('/terms', 'public.terms')->name('terms');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/links/{link:code}', LinkAnalytics::class)->name('links.show');
});

// Protected external cron endpoint (drains queued click jobs + keeps free host awake)
Route::get('/cron/queue/{token}', function (string $token) {
    $secret = (string) config('services.cron.secret');
    abort_if($secret === '' || ! hash_equals($secret, $token), 403);

    $hbUrl = rtrim((string) config('services.cadence.heartbeat_url'), '/');
    $hbStatus = 'skipped (CADENCE_HEARTBEAT_URL empty)';
    if ($hbUrl !== '') {
        try {
            $startRes = Http::withUserAgent('ShortlyCron/1.0')->timeout(5)->get("{$hbUrl}/start");
            $hbStatus = 'start=' . $startRes->status();
        } catch (\Throwable $e) {
            $hbStatus = 'start_err=' . $e->getMessage();
            report($e);
        }
    }

    try {
        Artisan::call('queue:work', [
            'connection'        => 'database',
            '--stop-when-empty' => true,
            '--tries'           => 3,
            '--max-time'        => 25,
        ]);
        $queueOutput = trim(Artisan::output());

        Artisan::call('schedule:run');
        $scheduleOutput = trim(Artisan::output());

        if ($hbUrl !== '') {
            try {
                $pingRes = Http::withUserAgent('ShortlyCron/1.0')->timeout(5)->get($hbUrl);
                $hbStatus .= ' ping=' . $pingRes->status();
            } catch (\Throwable $e) {
                $hbStatus .= ' ping_err=' . $e->getMessage();
                report($e);
            }
        }
    } catch (\Throwable $e) {
        if ($hbUrl !== '') {
            try {
                Http::withUserAgent('ShortlyCron/1.0')->timeout(5)->withBody($e->getMessage(), 'text/plain')->post("{$hbUrl}/fail");
            } catch (\Throwable) {
            }
        }

        throw $e;
    }

    return response()->json([
        'ok'               => true,
        'heartbeat_status' => $hbStatus,
        'queue_output'     => $queueOutput,
        'schedule_output'  => $scheduleOutput,
        'ran_at'           => now()->toIso8601String(),
    ]);
})->name('cron.queue');

// Keep catch-all short link redirect at the very bottom!
Route::get('/{code}', [RedirectController::class, 'redirect'])->name('links.redirect');
