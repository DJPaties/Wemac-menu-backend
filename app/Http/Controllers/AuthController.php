<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user (optional, you can skip if only admin exists)
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false, // regular user
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Login (admin or normal user)
     */
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json(['error' => 'Invalid credentials'], 401);
    }

    $user = User::where('email', $request->email)->first();

    // Generate and save a new API token
    $token = Str::random(60);
    $user->api_token = $token;
    $user->save();

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
}

    /**
     * Logout
     */
public function logout(Request $request)
{
    $user = auth()->user();
    if ($user) {
        $user->api_token = null;
        $user->save();
    }

    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}
}
