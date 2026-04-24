<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\User;
use Database\Seeders\AcademicSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Ram',
            'email' => 'ram@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        $now = now();

        Grade::insert([
            ['name' => '6A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '6B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '7A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '7B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '8A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '8B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '9A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '9B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '9C', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '10A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '10B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '10C', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '11A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '11B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '11C', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '12A', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '12B', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '12C', 'created_at' => $now, 'updated_at' => $now],
            ['name' => '12D', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->call(AcademicSeeder::class);
    }
}
