<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    // List permissions
    public function index()
    {
        $permissions = Permission::all();
        return response()->json($permissions);
    }

    // Create permission
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'description' => 'nullable|string'
        ]);

        $permission = Permission::create($request->all());
        return response()->json(['message' => 'Permission created', 'permission' => $permission]);
    }

    // Update permission
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $permission->update($request->only('name', 'description'));

        return response()->json(['message' => 'Permission updated', 'permission' => $permission]);
    }

    // Delete permission
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return response()->json(['message' => 'Permission deleted']);
    }
}
