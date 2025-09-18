<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed admin default
        Admin::create([
            'name' => 'fadilakbar112019@gmail.com',
            'email' => 'fadilakbar112019@gmail.com',
            'password' => Hash::make('Movistar46'), // Ganti dengan password yang aman
        ]);
    }
}
