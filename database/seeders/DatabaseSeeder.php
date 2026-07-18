<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'superadmin@kasir.com'],
            [
                'name' => 'Superadmin Platform',
                'password' => 'password', // casted automatically in User model
                'shop_id' => null,
                'role' => 'superadmin',
            ]
        );
    }
}
