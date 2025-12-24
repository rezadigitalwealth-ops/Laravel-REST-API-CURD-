<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        $fields = request()->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8,confirmed',
        ]);

        $user = User::create($fields);
        $token = $user->createToken($user->name)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user,
            'token' => $token
        ], 201);

    }

    public function login()
    {
        request()->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required',
        ]);

        $user = User::where('email', request('email'))->first();

        if(!$user || !Hash::check(request('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials are incorrect.',
            ]);
        }

        $token = $user->createToken($user->name)->plainTextToken;
        return response()->json([
            'success' => true,
            'message' => 'User Logged in successfully',
            'data' => $user,
            'token' => $token
        ], 201);
    }

    public function logout()
    {
        request()->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'User Logged out successfully',
        ], 201);
    }
}
