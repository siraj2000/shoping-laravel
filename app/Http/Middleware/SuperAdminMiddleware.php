<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check() || ! Auth::user()->hasPermission('manage_admins')) {
            return redirect()->route('home')->with('error', __('shop.flash.super_admin_denied'));
        }

        return $next($request);
    }
}
