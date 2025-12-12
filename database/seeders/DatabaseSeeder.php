<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $admin = Role::create(['name' => 'Admin']);
        $manager = Role::create(['name' => 'Manager']);
        $kasir = Role::create(['name' => 'Kasir']);

        // Create Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@coffee.com',
            'password' => bcrypt('password'),
            'role_id' => $admin->id,
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@coffee.com',
            'password' => bcrypt('password'),
            'role_id' => $manager->id,
        ]);

        User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@coffee.com',
            'password' => bcrypt('password'),
            'role_id' => $kasir->id,
        ]);

        // Create Categories
        Category::create(['name' => 'Coffee']);
        Category::create(['name' => 'Non-Coffee']);
        Category::create(['name' => 'Food']);
        Category::create(['name' => 'Snack']);
    }
}
