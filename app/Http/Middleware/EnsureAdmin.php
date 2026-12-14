<?php

namespace App\Http\Middleware;

use App\Support\Admin;
use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! Admin::check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
