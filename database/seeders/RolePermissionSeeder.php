<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $admin = Role::create([
            'name' => 'admin',
            'description' => 'Administrator'
        ]);

        $projectManager = Role::create([
            'name' => 'project-manager',
            'description' => 'Project Manager'
        ]);

        $user = Role::create([
            'name' => 'user',
            'description' => 'Regular User'
        ]);

        // Create Permissions
        $createProject = Permission::create([
            'name' => 'create-project',
            'description' => 'Can create projects'
        ]);

        $editProject = Permission::create([
            'name' => 'edit-project',
            'description' => 'Can edit projects'
        ]);

        $deleteProject = Permission::create([
            'name' => 'delete-project',
            'description' => 'Can delete projects'
        ]);

        // Assign Permissions to Roles
        $admin->permissions()->attach([
            $createProject->id,
            $editProject->id,
            $deleteProject->id
        ]);

        $projectManager->permissions()->attach([
            $createProject->id,
            $editProject->id
        ]);

        // Optionally, assign a role to a default admin user
        // $user = \App\Models\User::first();
        // $user->roles()->attach($admin->id);
    }
}
