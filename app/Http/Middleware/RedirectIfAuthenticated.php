<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // إذا كان المستخدم أدمن، حوله للوحة التحكم
                if (Auth::user()->hasRole('admin')) {
                    return redirect()->route('admin.dashboard');
                }
                // إذا كان مستخدم عادي، حوله للداشبورد العادي
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}
