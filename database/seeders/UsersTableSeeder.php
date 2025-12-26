<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('role_user')->delete();
        DB::table('users')->delete();

        $adminRole   = Role::where('name', 'Admin')->first();
        $managerRole = Role::where('name', 'Manager')->first();
        $salesRole   = Role::where('name', 'Sales')->first();

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->roles()->attach($adminRole);

        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
        ]);
        $manager->roles()->attach($managerRole);

        $sales1 = User::create([
            'name' => 'Sales User 1',
            'email' => 'sales1@example.com',
            'password' => Hash::make('password'),
        ]);
        $sales1->roles()->attach($salesRole);

        $sales2 = User::create([
            'name' => 'Sales User 2',
            'email' => 'sales2@example.com',
            'password' => Hash::make('password'),
        ]);
        $sales2->roles()->attach($salesRole);
    }
}
