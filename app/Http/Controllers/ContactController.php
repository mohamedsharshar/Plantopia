<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactMail;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

    public function sendMail(Request $request)
    {
        // التحقق من أن الطلب AJAX
        if ($request->ajax() || $request->wantsJson()) {
            // Validation
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string|min:10|max:2000',
            ], [
                'name.required' => 'الاسم مطلوب',
                'name.max' => 'الاسم يجب ألا يزيد عن 255 حرف',
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'يجب إدخال بريد إلكتروني صحيح',
                'email.max' => 'البريد الإلكتروني يجب ألا يزيد عن 255 حرف',
                'subject.required' => 'الموضوع مطلوب',
                'subject.max' => 'الموضوع يجب ألا يزيد عن 255 حرف',
                'message.required' => 'الرسالة مطلوبة',
                'message.min' => 'الرسالة يجب أن تحتوي على 10 أحرف على الأقل',
                'message.max' => 'الرسالة يجب ألا تزيد عن 2000 حرف',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // تخزين الرسالة في قاعدة البيانات
            try {
                ContactMessage::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'subject' => $request->subject,
                    'message' => $request->message,
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء حفظ الرسالة. يرجى المحاولة مرة أخرى.'
                ], 500);
            }

            // محاولة إرسال البريد الإلكتروني (اختياري)
            try {
                Mail::to('mmshsh05@gmail.com')->send(new ContactMail(
                    $request->name,
                    $request->email,
                    $request->subject,
                    $request->message
                ));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Mail sending failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.'
            ]);
        }

        // للطلبات العادية (non-AJAX) - استخدام FormRequest
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'تم إرسال رسالتك بنجاح!');
    }
}
