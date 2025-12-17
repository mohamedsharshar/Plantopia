<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        // Mark as read
        if (!$message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'تم حذف الرسالة بنجاح');
    }

    public function markAsRead(ContactMessage $message)
    {
        $message->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return back()->with('success', 'تم تحديد الرسالة كمقروءة');
    }

    public function markAsUnread(ContactMessage $message)
    {
        $message->update([
            'is_read' => false,
            'read_at' => null
        ]);

        return back()->with('success', 'تم تحديد الرسالة كغير مقروءة');
    }

    public function markAllAsRead()
    {
        ContactMessage::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return back()->with('success', 'تم تحديد جميع الرسائل كمقروءة');
    }

    // API endpoint for notification count
    public function unreadCount()
    {
        return response()->json([
            'count' => ContactMessage::where('is_read', false)->count()
        ]);
    }
}
