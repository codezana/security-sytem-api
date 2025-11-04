<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Login
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password', 'username');

        if (isset($credentials['email'])) {
            $credentials['email'] = $credentials['email'];
        } elseif (isset($credentials['username'])) {
            $credentials['email'] = $credentials['username'];
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('Personal Access Token')->plainTextToken;

            return response()->json([
                'user' => $user,
                'token' => $token
            ]);
        } else {
            return response()->json(['error' => 'پێویستە چوونەژوورەوە بکەیت'], 401);
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'بەسەرکەوتوویی چوونەدەرەوە کرا']);
    }
}
