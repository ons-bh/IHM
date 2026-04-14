<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin
        User::create([
            'name'      => 'Admin ',
            'email'     => 'admin@gmail.tn',
            'password'  => bcrypt('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);


    }
}
