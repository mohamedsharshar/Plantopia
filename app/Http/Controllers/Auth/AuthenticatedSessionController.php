<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        // تحديد وجهة التحويل بناءً على الـ role المختار
        $selectedRole = $request->input('role_redirect');
        
        if ($selectedRole === 'admin') {
            $redirectUrl = route('admin.dashboard');
        } else {
            $redirectUrl = route('home');
        }

        // إذا كان الطلب AJAX، أرجع JSON response
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'redirect' => $redirectUrl,
                'user' => [
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                    'role' => $selectedRole
                ]
            ]);
        }

        // إذا كان طلب عادي، أرجع redirect
        return redirect($redirectUrl);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
