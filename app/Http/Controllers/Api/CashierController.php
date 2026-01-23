<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        
        $query = User::with(['role','store','store.level'])
                ->where('store_id',$request->user()->store_id)
                ->whereHas('role', function($q) {
                    $q->where('name','kasir'); // ambil user yang role != super_admin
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
        $user = User::with(['role','store','store.level'])->where('id',$id)->first();
        if($user){
            return response()->json($user);
        }
        return response()->json([
                'message'=>'Data not found'
            ],404);
        
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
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
        $kasirRole = Role::where('name','kasir')->first();
        $kasir = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id'  => $kasirRole->id,
                'store_id' => $request->user()->store_id
            ]);
            $kasir->assignRole($kasirRole->name);
            DB::commit();
            return response()->json($kasir->load(['role','store','store.level']));
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }
    public function update(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|required|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $id,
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
        $user = User::with(['role','store','store.level'])->where('id',$id)->first();
        if(!$user){
            return response()->json([
                'message'=>'Data not found'
            ],404);
        }
        if (isset($data['name'])) $user->name = $data['name'];
        if (isset($data['email'])) $user->email = $data['email'];
        if (isset($data['store_id'])) $user->store_id = $data['store_id'];
        if (!empty($data['password'])) $user->password = $data['password'];


        if (isset($data['role'])) {
            $user->syncRoles([$data['role']]);
        }
        
        $user->save();
        return response()->json($user->load(['role','store','store.level']));
    }

    public function destroy(Request $request, $id)
    {
        $user = User::where([
            'id'=>$id,
            'store_id'=>$request->user()->store_id
        ])->with(['role','store','store.level'])
                ->whereHas('role', function($q) {
                    $q->where('name','kasir'); 
                })->delete();
        if($user){
            return response()->json(['message'=>'User deleted']);
        }
        return response()->json(['message'=>'User delete failed']);
    }
}
