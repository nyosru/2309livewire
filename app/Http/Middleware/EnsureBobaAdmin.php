<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBobaAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('boba_admin_authenticated') !== true) {
            $request->session()->put('url.intended', $request->getRequestUri());

            return redirect()->away('/admin/login');
        }

        return $next($request);
    }
}
