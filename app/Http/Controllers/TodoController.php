<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TodoController extends Controller
{

    public function index()
    {
        return response()->json([
            'message' => 'This route works! List of todos will go here later.'
        ]);
    }


    public function store(Request $request)
    {
        return response()->json([
            'message' => 'This route works! New todo would be created here.'
        ], 201);
    }
}