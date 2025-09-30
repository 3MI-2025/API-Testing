<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bebida;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Bebida::factory(50)->create();
        Bebida::factory(5)->create([
            "deleted_at" => now(),
        ]);

        Bebida::factory(1)->create([
            "id" => 1000
        ]);
        Bebida::factory(1)->create([
            "id" => 1001
        ]);




    }

        
}
