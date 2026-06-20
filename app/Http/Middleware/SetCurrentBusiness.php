<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentBusiness
{
    public function handle(Request $request, Closure $next): Response
    {
        $businesses = $request->user()->businesses;
        $business = $businesses->firstWhere('id', $request->session()->get('business_id'))
            ?? $businesses->first();

        if ($business) {
            $request->session()->put('business_id', $business->id);
            $request->attributes->set('current_business', $business);
        }

        return $next($request);
    }
}
