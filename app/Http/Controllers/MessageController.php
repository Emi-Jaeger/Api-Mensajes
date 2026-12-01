<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    // MessageController.php
    public function index()
    {
        return Message::with('user:id,name')->orderBy('created_at')->get();
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string|max:1000',
        ]);
    
        $message = Message::create($data);
        return response()->json($message->load('user:id,name'), 201);
    }
}
