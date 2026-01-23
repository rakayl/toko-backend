<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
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
        $token = $user->createToken('access-token', $scopes);
        return response()->json([
            'token_type'   => 'Bearer',
            'access_token' => $token->accessToken,
            'token'=>$token,
            'scopes'       => $scopes,
        ]);
    }

    public function me(Request $request)
    {
        return $request->user()->load('role','role.permissions','store');
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return response()->json(['message' => 'Logged out']);
    }
    public function update(Request $request)
    {
        $user = $request->user();
        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|required|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        
            DB::beginTransaction();
        try {
            
            $data = $validator->validated();

            if (!empty($data['password'])) {
                $user->password = bcrypt($data['password']);
            }
            if (isset($data['name'])) $user->name = $data['name'];
            if (isset($data['email'])) $user->email = $data['email'];

            $user->save();
            DB::commit();
            return response()->json($user->load(['roles','store']));
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }

    }
}
