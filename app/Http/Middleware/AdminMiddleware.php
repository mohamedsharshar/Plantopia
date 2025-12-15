<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login')->with('error', 'يجب تسجيل الدخول كمدير أولاً');
        }

        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.login')->with('error', 'غير مصرح لك بالوصول لهذه الصفحة - يجب أن تكون مدير');
        }

        return $next($request);
    }
}