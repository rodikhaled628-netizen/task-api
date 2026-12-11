<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        
        $task = Task::create([
            'user_id' => Auth::id(), 
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => false,
        ]);

        return response()->json([
            'message' => 'Successfully added',
            'task' => $task
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task=Task::where('user_id',Auth::id())->find($id);
        if(!$task){
            return response()->json(['message'=>'you donot have access'],404);

        }
        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                $task=Task::where('user_id',Auth::id())->find($id);
        if(!$task){
            return response()->json(['message'=>'task not found'],404);

        }
        $request->validate([
            'title'=>'sometimes|required|max:255',
            'description'=>'nullable|string',
            'is_completed'=>'sometimes|boolean'
        ]);
        $task->update($request->all());
        return response()->json([
            'message'=>'task updated successfully',
            'task'=>$task
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::where('user_id', Auth::id())->find($id);

        if (!$task) {
            return response()->json(['message' => 'task not found'], 404);
        }

        $task->delete();

        return response()->json(['message' => 'task deleted successfully']);
    }
}
