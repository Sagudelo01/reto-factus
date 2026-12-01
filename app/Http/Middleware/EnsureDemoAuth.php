<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('demo_authenticated')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
