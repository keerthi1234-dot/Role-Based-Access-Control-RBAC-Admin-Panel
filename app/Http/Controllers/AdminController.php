<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class AdminController extends Controller
{
    public function listUsers()
    {
        return User::with('roles')->get();
    }

    public function assignRole(Request $request, $userId)
    {
        $request->validate(['role'=>'required|string']);
        $user = User::findOrFail($userId);
        $role = Role::firstOrCreate(['name'=>$request->role]);
        $user->roles()->syncWithoutDetaching($role->id);

        return response()->json(['message'=>'Role assigned successfully']);
    }
}
