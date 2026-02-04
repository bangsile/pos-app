<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $this->role();
        $this->user();
    }

    public function user()
    {
        $user = \App\Models\SystemUser::create([
            'name' => "superadmin",
            'email' => "superadmin@mail.com",
            'password' => Hash::make('superadmin'),
        ]);
        $user->assignRole('super-admin');

        $tenant = \App\Models\Tenant::create([
            'name' => "Tenant 1",
            'status' => "active"
        ]);
        $outlet = \App\Models\Outlet::create([
            'name' => "Outlet 1",
            'tenant_id' => $tenant->id,
            'address' => 'Jl. In Aja Dulu'
        ]);

        $user = \App\Models\User::create([
            'name' => "Owner",
            'email' => "owner@mail.com",
            'password' => Hash::make('owner'),
            'tenant_id' => $tenant->id,
        ]);
        $user->assignRole('owner');

        $user = \App\Models\User::create([
            'name' => "admin",
            'email' => "admin@mail.com",
            'password' => Hash::make('admin'),
            'tenant_id' => $tenant->id,
            'outlet_id' => $outlet->id,
        ]);
        $user->assignRole('admin');

        $user = \App\Models\User::create([
            'name' => "Kasir",
            'email' => "kasir@mail.com",
            'password' => Hash::make('kasir'),
            'tenant_id' => $tenant->id,
            'outlet_id' => $outlet->id,
        ]);
        $user->assignRole('cashier');
        
    }

    public function role()
    {
        Role::create(['name' => 'super-admin', 'guard_name' => 'system_users']);
        Role::create(['name' => 'owner']);
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'cashier']);
    }
}
