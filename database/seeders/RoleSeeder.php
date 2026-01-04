<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleHR = Role::create(['name' => 'hr']);
        $roleEmployee = Role::create(['name' => 'employee']);

        // Create Permissions (Placeholder for now)
        // Permission::create(['name' => 'edit articles']);

        // Create Admin User
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@erp.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($roleAdmin);

        // Create HR User
        $hr = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@erp.com',
            'password' => Hash::make('password'),
        ]);
        $hr->assignRole($roleHR);

        // Create Employee User
        $employee = User::create([
            'name' => 'John Doe',
            'email' => 'employee@erp.com',
            'password' => Hash::make('password'),
        ]);
        $employee->assignRole($roleEmployee);
    }
}
