<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequirePremium
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->isPremium()) {
            return redirect()
                ->route('pricing')
                ->withErrors(['premium' => 'Fitur ini tersedia untuk akun Premium.']);
        }

        return $next($request);
    }
}
