<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only([
            'email',
            'password'
        ]);

        if (!Auth::attempt($credentials)) {

            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas'
            ], 401);

        }

        $user = Auth::user();

        $token = $user->createToken('api-token')
            ->plainTextToken;

        return response()->json([
            'success' => true,

            'message' => 'Login exitoso',

            'data' => [
                'token' => $token,

                'user' => $user
            ]
        ]);
    }

    public function logout(): JsonResponse
    {
        auth()->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente'
        ]);
    }
}
