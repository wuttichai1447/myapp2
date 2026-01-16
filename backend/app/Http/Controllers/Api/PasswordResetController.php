<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    /**
     * ส่งลิงก์รีเซ็ตรหัสผ่านไปยังอีเมล
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'ส่งลิงก์รีเซ็ตรหัสผ่านไปยังอีเมลแล้ว',
            ]);
        }

        throw ValidationException::withMessages([
            'email' => ['ไม่สามารถส่งอีเมลได้ กรุณาลองใหม่อีกครั้ง'],
        ]);
    }

    /**
     * รีเซ็ตรหัสผ่าน
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'รีเซ็ตรหัสผ่านสำเร็จ',
            ]);
        }

        throw ValidationException::withMessages([
            'email' => ['ไม่สามารถรีเซ็ตรหัสผ่านได้ Token อาจหมดอายุแล้ว'],
        ]);
    }
}
