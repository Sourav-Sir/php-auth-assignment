<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;

class PasswordController extends Controller
{
    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required'
        ]);

        $user = JWTAuth::parseToken()->authenticate();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'message' => 'Invalid old password'
            ], 401);
        }

        if ($request->old_password === $request->new_password) {
            return response()->json([
                'message' => 'Old password not allowed'
            ], 400);
        }

        if ($request->new_password !== $request->confirm_password) {
            return response()->json([
                'message' => 'Passwords do not match'
            ], 400);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'message' => 'Password changed successfully'
        ]);
    }

    /**
     * Verify Password
     */
    public function verifyPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(false);
        }

        return response()->json(
            Hash::check($request->password, $user->password)
        );
    }
}