<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ContactMessage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except(['login', 'authenticate', 'logout']);
    }

    public function index()
    {
        $stats = [
            'users' => User::count(),
            'admins' => User::role('admin')->count(),
            'roles' => Role::count(),
            'permissions' => Permission::count(),
            'messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentMessages'));
    }

    public function login()
    {
        if (auth()->check() && auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function authenticate()
    {
        $credentials = request()->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (auth()->attempt($credentials)) {
            if (auth()->user()->hasRole('admin')) {
                return redirect()->route('admin.dashboard')->with('success', 'مرحباً بك في لوحة التحكم');
            } else {
                auth()->logout();
                return back()->with('error', 'غير مصرح لك بالوصول للوحة التحكم');
            }
        }

        return back()->with('error', 'بيانات الدخول غير صحيحة');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}