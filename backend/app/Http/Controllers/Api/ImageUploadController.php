<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    /**
     * อัปโหลดรูปภาพ
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        try {
            $file = $request->file('image');
            $userId = $request->user()->id;
            
            // สร้างชื่อไฟล์: user_id_timestamp_random.extension
            $filename = $userId . '_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // บันทึกไฟล์ใน storage/app/public/products
            $path = $file->storeAs('products', $filename, 'public');
            
            // สร้าง URL สำหรับเข้าถึงไฟล์
            $url = Storage::disk('public')->url($path);

            return response()->json([
                'message' => 'อัปโหลดรูปภาพสำเร็จ',
                'url' => $url,
                'path' => $path,
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Image upload error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
