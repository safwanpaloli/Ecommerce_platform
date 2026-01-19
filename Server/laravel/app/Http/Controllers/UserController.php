<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'user.name' => 'required|string|max:255',
            'user.email' => 'required|string|email|max:255|unique:users,email',
            'user.password' => 'required|string|min:8',
    ]);

        $attribute = Collect($request->input('user'));
        User::updateOrCreate([
            'id' => $attribute->get('id')
        ], [
            'id' => $attribute->get('id'),
            'name' => $attribute->get('name'),
            'email' => $attribute->get('email'),
            'password' => $attribute->get('password')
        ]);

        return response()->json(['message' => 'User added successfully'], 201);
    }

    public function deleteUser($id)
    {
        User::destroy($id);
        return response()->json(['message' => 'User deleted successfully'], 200);
    }

    public function getUsers()
    {
        return User::query()->get();
    }

    public function getUser($id)
    {
        return User::find($id);
    }

}
