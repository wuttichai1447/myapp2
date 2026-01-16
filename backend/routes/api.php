<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ImageUploadController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes สำหรับ API ทั้งหมดจะมี prefix /api
| เช่น /api/login, /api/register
|
| การเรียกใช้งาน:
| - POST http://localhost:8000/api/register
| - POST http://localhost:8000/api/login
| - GET  http://localhost:8000/api/user (ต้องมี Token)
| - POST http://localhost:8000/api/logout (ต้องมี Token)
|
*/

// ==========================================================================
// Public Routes (ไม่ต้อง Login)
// ==========================================================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Password Reset
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

// ==========================================================================
// Protected Routes (ต้อง Login - ใช้ Sanctum Token)
// ==========================================================================

Route::middleware('auth:sanctum')->group(function () {
    // ดึงข้อมูลผู้ใช้ปัจจุบัน
    Route::get('/user', [AuthController::class, 'user']);
    
    // ออกจากระบบ
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Profile Management
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    
    // Products Management
    Route::apiResource('products', ProductController::class);
    Route::get('/products/statistics/overview', [ProductController::class, 'statistics']);
    
    // Image Upload
    Route::post('/upload/image', [ImageUploadController::class, 'upload']);
    
    // ========================================
    // เพิ่ม API routes อื่นๆ ได้ที่นี่
    // ========================================
});
