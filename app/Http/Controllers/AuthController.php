<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DateTime;
use DateTimeZone;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Generate 6-digit OTP
     */
    private function generateOTP()
    {
        return rand(100000, 999999);
    }

    /**
     * Indian timezone
     */
    private function indianTime()
    {
        return new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    }

    /**
     * Register User
     */
    public function register(Request $request)
    {
        $request->validate([
            'mobile' => 'required|unique:users,mobile',
            'email' => 'required|email|unique:users,email',
            'profile_image' => 'required',
            'password' => 'required|min:6'
        ]);

        $emailOTP = $this->generateOTP();
        $mobileOTP = $this->generateOTP();
        $time = $this->indianTime()->format('Y-m-d H:i:s');

        $user = User::create([
            'mobile' => $request->mobile,
            'email' => $request->email,
            'profile_image' => base64_encode($request->profile_image),
            'password' => Hash::make($request->password),
            'email_otp' => $emailOTP,
            'mobile_otp' => $mobileOTP,
            'email_otp_generated_at' => $time,
            'mobile_otp_generated_at' => $time,
            'email_otp_used' => false,
            'mobile_otp_used' => false,
            'login_count' => 0
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'email_otp' => $emailOTP,
            'mobile_otp' => $mobileOTP
        ], 201);
    }

    /**
     * Regenerate OTP
     */
    public function generateOTPAgain(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'mobile' => 'nullable'
        ]);

        if (!$request->email && !$request->mobile) {
            return response()->json([
                'message' => 'Email or mobile is required'
            ], 400);
        }

        $otp = $this->generateOTP();
        $time = $this->indianTime()->format('Y-m-d H:i:s');

        if ($request->email) {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Email not found'
                ], 404);
            }

            $user->update([
                'email_otp' => $otp,
                'email_otp_generated_at' => $time,
                'email_otp_used' => false
            ]);
        }

        if ($request->mobile) {
            $user = User::where('mobile', $request->mobile)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Mobile not found'
                ], 404);
            }

            $user->update([
                'mobile_otp' => $otp,
                'mobile_otp_generated_at' => $time,
                'mobile_otp_used' => false
            ]);
        }

        return response()->json([
            'message' => 'OTP generated successfully',
            'otp' => $otp,
            'expires_in' => '5 minutes'
        ]);
    }

    /**
     * Verify OTP + Login
     */
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        $user = null;
        $currentTime = $this->indianTime()->getTimestamp();

        if ($request->email) {
            $user = User::where('email', $request->email)
                ->where('email_otp', $request->otp)
                ->where('email_otp_used', false)
                ->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Invalid OTP'
                ], 401);
            }

            $generatedTime = strtotime($user->email_otp_generated_at);

            if (($currentTime - $generatedTime) > 300) {
                return response()->json([
                    'message' => 'OTP expired'
                ], 401);
            }

            $user->email_otp_used = true;
        }

        if ($request->mobile) {
            $user = User::where('mobile', $request->mobile)
                ->where('mobile_otp', $request->otp)
                ->where('mobile_otp_used', false)
                ->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Invalid OTP'
                ], 401);
            }

            $generatedTime = strtotime($user->mobile_otp_generated_at);

            if (($currentTime - $generatedTime) > 300) {
                return response()->json([
                    'message' => 'OTP expired'
                ], 401);
            }

            $user->mobile_otp_used = true;
        }

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $user->login_count += 1;
        $user->save();

        $token = JWTAuth::fromUser($user, [
            'email' => $user->email,
            'mobile' => $user->mobile
        ]);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'login_count' => $user->login_count
        ]);
    }
}