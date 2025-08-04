<?php

namespace App\Http\Controllers;

use Hash;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
	public function index()
	{
        $users = User::all();
        return response()->json($users);
	}

	public function create()
	{
	}

	public function store( StoreUserRequest $request )
	{

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();

        return response()->json(['message' => 'User created successfully', 'user' => $user], 201);
	}

	public function show( $id )
	{
        $user = User::findOrFail($id);
        return response()->json($user);
	}

	public function edit( $id )
	{
	}

	public function update( UpdateUserRequest $request, $id )
	{
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return response()->json(['message' => 'User updated successfully', 'user' => $user]);
	}

	public function destroy( $id )
	{
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message' => 'User deleted successfully']);
	}
}
