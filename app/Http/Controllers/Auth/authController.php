<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class authController extends Controller
{

    public function pruebas()
    {
        return response()->json([
            "ok" => "todo funciona"
        ]);
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|min:6',
                'password' => 'required|min:6'
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        $user = auth()->user();
        $user_id = $user->id;
        $state_user = $user->state;
        $foto_user = $user->foto_usuario;

        $current_time = date('H:i:s');
        $current_date = date('Y-m-d');

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 42000,
            'current_time' => $current_time,
            'current_date' => $current_date,
            'user_id' => $user_id,
            'state_user' => $state_user,
            'foto_user' => $foto_user,
            'tipo_usuario' => $user->tipo_usuario
        ]);
    }
}