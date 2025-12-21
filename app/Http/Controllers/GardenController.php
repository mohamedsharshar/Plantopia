<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GardenController extends Controller
{
    public function index()
    {
        $plants = auth()->user()->plants()->latest()->get();
        
        $stats = [
            'total' => $plants->count(),
            'needs_watering' => $plants->filter(fn($p) => $p->needsWatering())->count(),
            'excellent' => $plants->where('health_status', 'excellent')->count(),
            'good' => $plants->where('health_status', 'good')->count(),
        ];

        return view('garden.index', compact('plants', 'stats'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'nullable|string|max:255',
                'location' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'planted_at' => 'nullable|date',
                'watering_frequency' => 'nullable|integer|min:1|max:30',
                'health_status' => 'nullable|in:excellent,good,fair,poor',
                'notes' => 'nullable|string|max:1000',
            ]);

            $validated['user_id'] = auth()->id();
            $validated['last_watered_at'] = now();

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('plants', 'public');
            }

            Plant::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة النبتة بنجاح!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Plant $plant)
    {
        // التأكد من ملكية النبتة
        if ($plant->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'planted_at' => 'nullable|date',
            'watering_frequency' => 'nullable|integer|min:1|max:30',
            'health_status' => 'nullable|in:excellent,good,fair,poor',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            if ($plant->image) {
                Storage::disk('public')->delete($plant->image);
            }
            $validated['image'] = $request->file('image')->store('plants', 'public');
        }

        $plant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث النبتة بنجاح!'
        ]);
    }

    public function destroy(Plant $plant)
    {
        if ($plant->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        if ($plant->image) {
            Storage::disk('public')->delete($plant->image);
        }

        $plant->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف النبتة بنجاح!'
        ]);
    }

    public function water(Plant $plant)
    {
        if ($plant->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        $plant->update(['last_watered_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'تم تسجيل الري بنجاح! 💧'
        ]);
    }

    public function show(Plant $plant)
    {
        if ($plant->user_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
        }

        return response()->json([
            'success' => true,
            'plant' => $plant
        ]);
    }
}
