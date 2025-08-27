<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller{
    public function index()
    {
        $user = User::all();
        return $user;
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $user = User::create([
            'name' =>$data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        return [
            'status' => 200,
            'mensage' => 'heh, Rx o pai',
            'user' => $user,
        ];
    }
}
