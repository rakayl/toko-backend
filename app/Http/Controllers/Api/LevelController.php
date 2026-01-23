<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LevelController extends Controller
{
    public function index()
    {
        return response()->json(Level::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:levels,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $level = Level::create([
                'name' => $request->name
            ]);
            DB::commit();
            return response()->json($level, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function show(Level $level)
    {
        return response()->json($level);
    }

    public function update(Request $request, Level $level)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:levels,name,' . $level->id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        DB::beginTransaction();
        try {
            $level->update([
                'name' => $request->name
            ]);
            DB::commit();
            return response()->json($level, 201);
        } catch (Exception $exc) {
            DB::rollBack();
            return response()->json([
                    'message' => 'Error',
                    'errors' => $exc->getMessage() 
            ], 500);
        }
    }

    public function destroy(Level $level)
    {
        $level->delete();
        return response()->json(['message' => 'Level deleted']);
    }
}
