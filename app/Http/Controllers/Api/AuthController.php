<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::with(['role','store'])
            ->where('email', $request->email)
            ->firstOrFail();

         if (! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($user->role->name === 'super_admin') {
            $scopes = [
                'manage-store',
                'manage-user',
                'manage-product',
                'view-product',
                'sell-product',
                'view-report',
            ];
        } elseif ($user->role->name === 'admin') {
            $scopes = ['manage-user', 'manage-product', 'view-report'];
        } else {
            $scopes = ['view-product','sell-product','view-report'];
        }

        $token = $user->createToken('access-token', $scopes)->accessToken;
        return response()->json([
            'token_type'   => 'Bearer',
            'access_token' => $token,
            'user'         => $user
        ]);
    }

    public function me(Request $request)
    {
        return $request->user()->load('role','store');
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return response()->json(['message' => 'Logged out']);
    }
}
