<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        
        $query = User::with(['role','store','store.level'])
                ->whereHas('role', function($q) {
                    $q->where('name', '!=', 'super_admin'); // ambil user yang role != super_admin
                });

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search){
                $q->where('name','like',"%$search%")
                  ->orWhere('email','like',"%$search%");
            });
        }

        if ($request->role) {
            $role = $request->role;
            $query->whereHas('role', function($q) use ($role){
                $q->where('name','like',"%$role%");
            });
        }

        if ($request->store) {
            $store = $request->store;
            $query->whereHas('store', function($q) use ($store){
                $q->where('name','like',"%$store%");
            });
        }

        $users = $query->paginate($request->get('per_page',10));

        return response()->json($users);
    }
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user->load(['role','store','store.level']));
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|required|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|string|min:6|confirmed',
            'role'     => 'sometimes|required|exists:roles,name',
            'store_id' => 'sometimes|required|exists:stores,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message'=>'Validation error',
                'errors'=>$validator->errors()
            ],422);
        }

        $data = $validator->validated();

        if (isset($data['name'])) $user->name = $data['name'];
        if (isset($data['email'])) $user->email = $data['email'];
        if (isset($data['store_id'])) $user->store_id = $data['store_id'];
        if (!empty($data['password'])) $user->password = $data['password'];

        $user->save();

        if (isset($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        return response()->json($user->load(['role','store','store.level']));
    }

    public function destroy(Request $request, User $user)
    {
        $user->delete();
        return response()->json(['message'=>'User deleted']);
    }
}
