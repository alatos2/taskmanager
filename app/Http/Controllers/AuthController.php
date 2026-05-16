<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request) {
        // validate incoming request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // check credentials
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['error'=>'Invalid credentials'], 401);
        }

        // find user and generate token
        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('api-token')->plainTextToken;

        // return token
        return response()->json(['token' => $token], 200);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'logged out successfully'], 200);
    }
}
