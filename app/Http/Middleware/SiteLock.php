<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SiteLock
{
    public function handle(Request $request, Closure $next)
    {
        if (! config('app.site_lock_enabled')) {
            return $next($request);
        }

        $open = $request->routeIs('site.unlock', 'site.unlock.check')
            || $request->session()->get('site_unlocked') === true;

        if (! $open) {
            return redirect()->guest(route('site.unlock'));
        }

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}