<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo; 
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {

        $todos = Todo::all(); 

        return response()->json([
            'todos' => $todos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);


        $todo = Todo::create([
            'title' => $request->title,
            'description' => $request->description,
            'completed' => false,
            'user_id' => 1 
        ]);

        return response()->json([
            'message' => 'Todo created successfully!',
            'todo' => $todo
        ], 201);
    }
}