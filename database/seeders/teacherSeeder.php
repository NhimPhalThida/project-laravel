<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        // create 20 fake teachers
        Teacher::factory()->count(100)->create();
    }
}
