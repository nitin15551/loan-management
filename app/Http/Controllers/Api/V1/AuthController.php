<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {

        // 1. User ko email se find karein
        $user = User::where('email', $request->email)->first();

        // 2. Password match check karein
        if(!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
                ], 
                401);
        }

        // 3. Purane tokens delete karein (Optional: Agar aap chahte ho ek waqt pe ek hi device login rahe)
        $user->tokens()->delete();

        // 4. Naya Sanctum Token generate karein
        // Hamein machine round mein 'abilities/roles' dikhane ke liye token name mein role pass kar sakte hain
        $token = $user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'success' => true,
            'message' => 'Authenticated successfully.',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]
        ], 200);
    }

    public function logout()
    {
        
       // Current logged in user ka token revoke/delete karein
        auth()->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Token revoked. Logged out successfully.'
        ]);
    }
}
