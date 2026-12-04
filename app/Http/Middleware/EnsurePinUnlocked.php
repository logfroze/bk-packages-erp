<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePinUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // If user hasn't set up a PIN yet, send to PIN setup
            if (! $user->hasPin() && ! $request->routeIs('pin.setup', 'pin.store', 'logout', 'app.lock')) {
                return redirect()->route('pin.setup');
            }

            // If device is locked (pin_unlocked === false), block all ERP routes (even on Browser Back)
            if (session('pin_unlocked') === false) {
                if ($request->expectsJson() || $request->header('X-BK-PJAX')) {
                    return response()->json(['locked' => true, 'redirect' => route('login')], 401);
                }

                return redirect()->route('login')
                    ->with('info', 'App is locked. Enter your 4-digit PIN to unlock.');
            }
        }

        $response = $next($request);

        // Prevent browser Back/Forward Cache (bfcache) from showing unlocked pages after locking
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
