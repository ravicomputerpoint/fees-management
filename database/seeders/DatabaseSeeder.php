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
            ['academic_id' => 1,'name' => '6A', 'fees' => 4800, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '6B', 'fees' => 4800, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '7A', 'fees' => 6000, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '7B', 'fees' => 6000, 'exam_fees' => 50,  'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '8A',  'fees' => 7200, 'exam_fees' => 50,'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '8B',  'fees' => 7200, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '9A',  'fees' => 8400, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '9B',  'fees' => 8400, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '9C',  'fees' => 8400, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '10A',  'fees' => 9600, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '10B',  'fees' => 9600, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '10C',  'fees' => 9600, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '11A',  'fees' => 10800, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '11B',  'fees' => 10800, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '11C',  'fees' => 10800, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '12A',  'fees' => 12000, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '12B',  'fees' => 12000, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '12C',  'fees' => 12000, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['academic_id' => 1, 'name' => '12D',  'fees' => 12000, 'exam_fees' => 50, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->call(AcademicSeeder::class);
    }
}
