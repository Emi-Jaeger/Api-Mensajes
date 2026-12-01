<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function login(Request $request)
{
    $data = $request->validate(['name' => 'required|string|max:50']);
    $user = User::firstOrCreate(['name' => $data['name']]);
    return response()->json($user, 200);
}
}
