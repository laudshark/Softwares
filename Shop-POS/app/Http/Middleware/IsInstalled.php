<?php

namespace App\Http\Middleware;

use Closure;

class IsInstalled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! isAppConfigured()) {
            return redirect()->route('install.index');
        }

        if (needsDesktopBootstrap()) {
            return redirect()->route('desktop.setup');
        }

        return $next($request);
    }
}
