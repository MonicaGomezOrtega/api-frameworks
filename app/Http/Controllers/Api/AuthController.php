<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
      public function login(Request $request)
{
    // 1. Validar los datos  qu viene del frontend
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    // 2. Intentar autenticar al usuario
    if (auth()->attempt($credentials)) {
        $user  = auth()->user();

        // 3. Crear el token de acceso con Sanctum
        $token = $user->createToken('api-token')->plainTextToken;

        // 4. Responder con el token y el tipo
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'Bearer',
            // Opcional: enviar datos del usuario
        ]);
    }

    // 5. Respuesta en caso de error de credenciales
    return response()->json([
        'message' => 'Credenciales invalidas'
    ], 401);
}
   public function logout(Request $request)
{
    // Revocamos (eliminamos) el token que se está usando actualmente
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Sesión cerrada correctamente'
    ], 200);
}



}
