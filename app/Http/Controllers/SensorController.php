<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SensorController extends Controller
{
    // IP الـ ESP8266
    private $espIP = '192.168.43.181';
    
    // Timeout سريع (2 ثانية بس)
    private $timeout = 2;

    // جلب البيانات من السنسور
    public function getData()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->connectTimeout(1)
                ->get("http://{$this->espIP}/data");
            
            if ($response->successful()) {
                return response()->json($response->json());
            }
            
            return response()->json(['error' => true, 'message' => 'فشل الاتصال'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'السنسور غير متصل'], 500);
        }
    }

    // تشغيل المضخة
    public function pumpOn()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->connectTimeout(1)
                ->get("http://{$this->espIP}/pump/on");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'فشل تشغيل المضخة'], 500);
        }
    }

    // إيقاف المضخة
    public function pumpOff()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->connectTimeout(1)
                ->get("http://{$this->espIP}/pump/off");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'فشل إيقاف المضخة'], 500);
        }
    }

    // تفعيل الوضع التلقائي
    public function autoMode()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->connectTimeout(1)
                ->get("http://{$this->espIP}/mode/auto");
            return response()->json($response->json());
        } catch (\Exception $e) {
            return response()->json(['error' => true, 'message' => 'فشل تفعيل الوضع التلقائي'], 500);
        }
    }
}
