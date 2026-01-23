<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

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
    public function show($user)
    {
        $user = User::findOrFail($user);
        if($user){
        return response()->json($user->load(['role','store','store.level']));
        }
         return response()->json([
                'message'=>'Data not found'
            ],404);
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
        
        DB::beginTransaction();
        try {
            
            $data = $validator->validated();
        if (isset($data['role_id'])) {
                $role = Role::where('id',$data['role_id'])->first();
                if($role){
                    $user->syncRoles([$data['role']]);
                }else{
                     return response()->json([
                            'message'=>'Role is not valid'
                        ],422);
                }
            }
            if (isset($data['name'])) $user->name = $data['name'];
            if (isset($data['email'])) $user->email = $data['email'];
            if (isset($data['store_id'])) $user->store_id = $data['store_id'];
            if (!empty($data['password'])) $user->password = $data['password'];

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

    public function destroy($user)
    {
        $user = User::where('id',$user)->delete();
        if($user){
            return response()->json(['message'=>'User deleted']);
        }
        return response()->json(['message'=>'User delete failed']);
    }
}
