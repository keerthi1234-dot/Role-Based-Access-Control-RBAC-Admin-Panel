<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RoleController extends Controller
{
    // List roles
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return response()->json($roles);
    }

    // Create role
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'description' => 'nullable|string'
        ]);

        $role = Role::create($request->all());
        return response()->json(['message' => 'Role created', 'role' => $role]);
    }

    // Update role
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->update($request->only('name', 'description'));

        return response()->json(['message' => 'Role updated', 'role' => $role]);
    }

    // Delete role
    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return response()->json(['message' => 'Role deleted']);
    }

    // Assign permission to role
    public function assignPermission(Request $request, $id)
    {
        $request->validate([
            'permission_id' => 'required|exists:permissions,id'
        ]);

        $role = Role::findOrFail($id);
        $role->permissions()->syncWithoutDetaching($request->permission_id);

        return response()->json(['message' => 'Permission assigned to role']);
    }

    // Remove permission from role
    public function removePermission(Request $request, $id)
    {
        $request->validate([
            'permission_id' => 'required|exists:permissions,id'
        ]);

        $role = Role::findOrFail($id);
        $role->permissions()->detach($request->permission_id);

        return response()->json(['message' => 'Permission removed from role']);
    }
}
