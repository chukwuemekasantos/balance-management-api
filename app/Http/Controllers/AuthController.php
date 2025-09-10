<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function GenerateAccessToken(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Try to find the user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Create new user if not found
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password)
            ]);
        } else {
            // Authenticate existing user
            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json(['message' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED);
            }
        }

        // Token expiry (example: 12 hours)
        $expiresAt = now()->addHours(24);

        // Generate token with expiry
        $token = $user->createToken('api_token', ['*'], $expiresAt)->plainTextToken;

        return response()->json([
            'token'      => $token,
            'type'       => 'Bearer',
            'expires_at' => $expiresAt->toDayDateTimeString(),
        ], Response::HTTP_OK);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }
}
