<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
        $data = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string']
            ]
        );
        
        $user = User::where('email', $data['email'])->first();
        if ($user === null) {
            return response()->json(['message' => 'Invalid email or password.'], 401);
        }
        if (!Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid email or password.'], 401);
        }
        $token = $user->createToken('yasmina-portal')->plainTextToken;
        return response()->json([
            'token' => $token,
            'role' => $user->role,
        ]);
    }
    public function logout(Request $request)
    {
        $user = $request->user();
        $token = $user->currentAccessToken();
        $token->delete();

        return response()->noContent();
    }
}
