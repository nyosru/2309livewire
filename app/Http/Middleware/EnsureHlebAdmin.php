<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureHlebAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->get('hleb_admin_authenticated') !== true) {
            return redirect('/admin/hleb/login');
        }

        return $next($request);
    }
}
