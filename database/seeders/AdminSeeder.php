<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => 'password', // Mutator will hash this if configured, or I should hash it manully if not.
            // Model cast says 'hashed', so setting plain text works in Laravel 11 if using `create`?
            // Wait, casts 'hashed' works when *retrieving*? No, when setting.
            // But usually I prefer Hash::make just in case.
            // The Admin model has `casts: ['password' => 'hashed']`.
            // So `create(['password' => 'plain'])` will automatically hash it.
        ]);
    }
}
