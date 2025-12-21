<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscriber;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // التحقق من وجود الإيميل مسبقاً
        $exists = Subscriber::where('email', $request->email)->exists();
        
        if ($exists) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'هذا البريد مسجل مسبقاً!'
                ], 422);
            }
            return back()->with('error', 'هذا البريد مسجل مسبقاً!');
        }

        Subscriber::create([
            'email' => $request->email,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'شكراً لاشتراكك! ستصلك آخر الأخبار والنصائح 🌱'
            ]);
        }

        return back()->with('success', 'شكراً لاشتراكك! ستصلك آخر الأخبار والنصائح 🌱');
    }
}
