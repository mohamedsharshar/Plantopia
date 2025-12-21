<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(20);
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
        return back()->with('success', 'تم حذف المشترك بنجاح');
    }

    public function export()
    {
        $subscribers = Subscriber::all();
        
        $csvContent = "Email,Subscribed At\n";
        foreach ($subscribers as $sub) {
            $csvContent .= $sub->email . "," . $sub->created_at . "\n";
        }
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="subscribers.csv"');
    }
}
