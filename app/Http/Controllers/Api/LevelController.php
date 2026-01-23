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

    public function show($level)
    {
        $level = Level::where('id',$level)->first();
        if($level){
            return response()->json($level);
        }
        return response()->json(['message'=>'Level not found']);
        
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

    public function destroy($level)
    {
        $level = Level::where('id',$level)->delete();
        if($level){
            return response()->json(['message'=>'Level deleted']);
        }
        return response()->json(['message'=>'Level delete failed']);
        
    }
}
