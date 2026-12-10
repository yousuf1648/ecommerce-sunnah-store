<?php

namespace App\Http\Middleware;

use Closure;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Owner admin (role 1) may open every admin page; staff (role 3) only
     * the pages their permissions allow (see admin_route_permission()).
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()->role_id;
        if ($role == 1) {
            return $next($request);
        }

        if ($role == 3) {
            $route = $request->route() ? $request->route()->getName() : null;
            if (staff_can(admin_route_permission($route))) {
                return $next($request);
            }
            Toastr::error('এই পেজ দেখার অনুমতি আপনার নেই।', 'Permission');
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('login');
    }
}
