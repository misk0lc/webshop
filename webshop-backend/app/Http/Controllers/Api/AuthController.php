<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Bejelentkezés - Bearer token visszaadása
     * POST /api/login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['A megadott adatok helytelenek.'],
            ]);
        }

        // Token generálása
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Kijelentkezés - Token törlése
     * POST /api/logout
     */
    public function logout(Request $request)
    {
        // Aktuális token törlése
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sikeresen kijelentkezett.',
        ]);
    }

    /**
     * Bejelentkezett felhasználó adatai
     * GET /api/user
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
