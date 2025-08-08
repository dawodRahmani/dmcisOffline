<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class Authcontroller extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);
        $user = User::create($data);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! password_verify($data['password'], $user->password)) {
            return response()->json(['message' => __('messages.invalid_credentials')], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);

    }

    public function UserProfile()
    {
        $userdata = auth()->user();

        return response()->json([
            'status' => true,
            'message' => __('messages.user_login_profile'),
            'data' => $userdata,
            'id' => auth()->user()->id,
        ]);
    }

    public function UserResource()
    {
        $userdata = new UserResource(User::findorFail(auth()->user()->id));

        return response()->json([
            'status' => true,
            'message' => __('messages.user_login_profile_with_resource'),
            'data' => $userdata,
            'id' => auth()->user()->id,
        ]);
    }

    public function logout(Request $request)
    {
        auth()->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => __('messages.user_logout_successfully'),

        ], 200);
    }
}
