<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    /**
     * แสดงรายการ Products ทั้งหมด
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('user')
            ->where('user_id', $request->user()->id);

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $products = $query->latest()->paginate(15);

        return response()->json($products);
    }

    /**
     * สร้าง Product ใหม่
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'image' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
            ]);

            // แปลง is_active เป็น boolean ถ้ายังไม่ใช่
            $isActive = isset($validated['is_active']) 
                ? filter_var($validated['is_active'], FILTER_VALIDATE_BOOLEAN)
                : true;

            $product = Product::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'image' => $validated['image'] ?? null,
                'is_active' => $isActive,
                'user_id' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'สร้างสินค้าสำเร็จ',
                'product' => $product->load('user'),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'ข้อมูลไม่ถูกต้อง',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Product creation error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'message' => 'เกิดข้อผิดพลาดในการสร้างสินค้า: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * แสดง Product เดียว
     */
    public function show(Request $request, Product $product): JsonResponse
    {
        // ตรวจสอบว่าเป็นเจ้าของสินค้าหรือไม่
        if ($product->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'ไม่พบสินค้า',
            ], 404);
        }

        return response()->json($product->load('user'));
    }

    /**
     * อัปเดต Product
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        // ตรวจสอบว่าเป็นเจ้าของสินค้าหรือไม่
        if ($product->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'ไม่พบสินค้า',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $product->update($validated);

        return response()->json([
            'message' => 'อัปเดตสินค้าสำเร็จ',
            'product' => $product->fresh()->load('user'),
        ]);
    }

    /**
     * ลบ Product
     */
    public function destroy(Request $request, Product $product): JsonResponse
    {
        // ตรวจสอบว่าเป็นเจ้าของสินค้าหรือไม่
        if ($product->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'ไม่พบสินค้า',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'ลบสินค้าสำเร็จ',
        ]);
    }

    /**
     * ดึงสถิติสินค้า
     */
    public function statistics(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        // จำนวนสินค้าทั้งหมด
        $totalProducts = Product::where('user_id', $userId)->count();

        // จำนวนสินค้าที่เปิดใช้งาน
        $activeProducts = Product::where('user_id', $userId)
            ->where('is_active', true)
            ->count();

        // จำนวนสินค้าที่ปิดใช้งาน
        $inactiveProducts = Product::where('user_id', $userId)
            ->where('is_active', false)
            ->count();

        // ราคารวมของสินค้าทั้งหมด
        $totalValue = Product::where('user_id', $userId)
            ->sum('price');

        // สินค้าล่าสุด (5 รายการ)
        $recentProducts = Product::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get(['id', 'name', 'price', 'image', 'created_at']);

        // สินค้าที่สต็อกต่ำ (น้อยกว่า 10)
        $lowStockProducts = Product::where('user_id', $userId)
            ->where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get(['id', 'name', 'stock', 'image']);

        // สินค้าที่หมดสต็อก
        $outOfStockProducts = Product::where('user_id', $userId)
            ->where('stock', 0)
            ->count();

        return response()->json([
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'inactive_products' => $inactiveProducts,
            'total_value' => (float) $totalValue,
            'recent_products' => $recentProducts,
            'low_stock_products' => $lowStockProducts,
            'out_of_stock_count' => $outOfStockProducts,
        ]);
    }
}
