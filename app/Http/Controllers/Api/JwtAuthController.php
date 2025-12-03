<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class JwtAuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        return response()->json([
            'status' => 'ok',
            'token' => $token
        ]);
    }

    public function me()
    {
        return response()->json([
            'status' => 'ok',
            'user' => Auth::user()
        ]);
    }

    public function logout()
    {
        Auth::logout();

        return response()->json([
            'status' => 'ok',
            'message' => 'Sesión cerrada'
        ]);
    }
}
