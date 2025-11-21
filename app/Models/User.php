<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'name','email','password',
    ];

    protected $hidden = [
        'password','remember_token',
    ];

    public function roles() {
    return $this->belongsToMany(Role::class);
}

public function hasRole($roleName) {
    return $this->roles()->where('name', $roleName)->exists();
}

public function hasPermission($permissionName) {
    foreach ($this->roles as $role) {
        if ($role->permissions()->where('name', $permissionName)->exists()) {
            return true;
        }
    }
    return false;
}

}
