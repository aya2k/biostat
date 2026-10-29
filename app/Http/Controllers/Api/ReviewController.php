<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return response()->json($reviews);
    }

    // ✅ إنشاء ريفيو جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'review' => 'required|string',
            'user_name' => 'required|string|max:255',
            'user_job' => 'nullable|string|max:255',
            'user_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('user_image')) {

            $fileName = time() . '.' . $request->file('user_image')->extension();
            $destinationPath = public_path('assets/reviews/image/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->file('user_image')->move($destinationPath, $fileName);

            // 👈 نخزن STRING فقط
            $validated['user_image'] = 'public/assets/reviews/image/' . $fileName;
        }

        $review = Review::create($validated);

        // 👈 نرجع الرابط كامل في response
        $review->user_image = $review->user_image
            ? asset($review->user_image)
            : null;

        return response()->json([
            'message' => 'Review created successfully ✅',
            'data' => $review
        ]);
    }


    // ✅ عرض ريفيو محدد
    public function show($id)
    {
        $review = Review::findOrFail($id);
        return response()->json($review);
    }

    // ✅ تعديل ريفيو
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'review' => 'nullable|string',
            'user_name' => 'nullable|string|max:255',
            'user_job' => 'nullable|string|max:255',
            'user_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('user_image')) {

            // ✅ حذف الصورة القديمة لو موجودة
            if ($review->user_image && file_exists(public_path($review->user_image))) {
                unlink(public_path($review->user_image));
            }

            // ✅ رفع الصورة الجديدة
            $fileName = time() . '.' . $request->file('user_image')->extension();
            $destinationPath = public_path('assets/reviews/image/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->file('user_image')->move($destinationPath, $fileName);

            // ✅ تخزين PATH فقط زي create
            $validated['user_image'] = 'public/assets/reviews/image/' . $fileName;
        }

        $review->update($validated);

        // ✅ رجوع URL في الريسبونس
        $review->user_image = $review->user_image
            ? asset($review->user_image)
            : null;

        return response()->json([
            'message' => 'Review updated successfully ✅',
            'data' => $review
        ]);
    }

    // ✅ حذف ريفيو
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_image && file_exists(public_path($review->user_image))) {
            unlink(public_path($review->user_image));
        }

        $review->delete();
        return response()->json(['message' => 'Review deleted successfully 🗑️']);
    }
}
