<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Store;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        return Store::with(['level'])->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")->orWhereHas('level', function ($q2) use ($request) {
                $q2->where('name', 'like', "%{$request->search}%");
            });
        })->paginate(10);
    }

    public function store(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'level_id' => 'required|exists:levels,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $store = Store::create($request->only('name','level_id'));

            $adminRole = Role::where('name','admin')->first();
            $kasirRole = Role::where('name','kasir')->first();

            $admin = User::create([
                'name'     => 'Admin '.$store->name,
                'email'    => 'admin_'.$store->id.'@toko.com',
                'password' => Hash::make('password'),
                'role_id'  => $adminRole->id,
                'store_id' => $store->id
            ]);
            
            $admin->assignRole($adminRole->name);
            $kasir = User::create([
                'name'     => 'Kasir '.$store->name,
                'email'    => 'kasir_'.$store->id.'@toko.com',
                'password' => Hash::make('password'),
                'role_id'  => $kasirRole->id,
                'store_id' => $store->id
            ]);
            $kasir->assignRole($kasirRole->name);
            DB::commit();
            return response()->json($store, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function show(Store $store)
    {
        return $store->load('users');
    }

    public function update(Request $request, Store $store)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'level_id' => 'required|exists:levels,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            
            $store->update($request->only('name','level_id'));
            DB::commit();
            return response()->json($store, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return response()->json(['message'=>'Store deleted']);
    }
}
