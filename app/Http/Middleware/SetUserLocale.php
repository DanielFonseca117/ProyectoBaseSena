<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetUserLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Prefer user preference, then session, then default
        $locale = null;

        if (Auth::check() && Auth::user()->language) {
            $locale = Auth::user()->language;
        } elseif ($request->session()->has('locale')) {
            $locale = $request->session()->get('locale');
        }

        if ($locale) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
