<?php

namespace Database\Seeders;

use App\Models\UserProfile; // 
use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Categorías
        $this->call(JobCategorySeeder::class);
        // Crea 10 perfiles de usuario con sus usuarios asociados
        UserProfile::factory()->count(10)->create();

         User::factory()->create([
             'name' => 'admin',
             'email' => 'test@admin.com',
             'role' => 'admin',
             'password' =>  Hash::make('admin123'),
         ]);
    }
}
