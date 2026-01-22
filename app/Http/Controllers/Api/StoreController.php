<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Store;
use App\Models\User;
use App\Models\Role;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        return Store::when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%");
        })->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'level' => 'required|in:pusat,cabang,retail',
        ]);

        $store = Store::create($request->only('name','level'));

        $adminRole = Role::where('name','admin')->first();
        $kasirRole = Role::where('name','kasir')->first();

        User::create([
            'name'     => 'Admin '.$store->name,
            'email'    => 'admin_'.$store->id.'@toko.com',
            'password' => Hash::make('password'),
            'role_id'  => $adminRole->id,
            'store_id' => $store->id
        ]);

        User::create([
            'name'     => 'Kasir '.$store->name,
            'email'    => 'kasir_'.$store->id.'@toko.com',
            'password' => Hash::make('password'),
            'role_id'  => $kasirRole->id,
            'store_id' => $store->id
        ]);

        return response()->json($store, 201);
    }

    public function show(Store $store)
    {
        return $store->load('users');
    }

    public function update(Request $request, Store $store)
    {
        $store->update($request->only('name','level'));
        return response()->json($store);
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return response()->json(['message'=>'Store deleted']);
    }
}
