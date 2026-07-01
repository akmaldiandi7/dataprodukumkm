<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin user if not exists
        if (!\App\Models\User::where('email', 'admin@umkm.com')->exists()) {
            \App\Models\User::create([
                'name' => 'Administrator',
                'email' => 'admin@umkm.com',
                'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            ]);
        }

        // Seed products
        $this->call(ProductSeeder::class);
    }
}
