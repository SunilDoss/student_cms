<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesTableSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            ['name' => 'Web Development', 'duration' => '3 months', 'fees' => 1500.00, 'is_active' => true],
            ['name' => 'Data Science', 'duration' => '6 months', 'fees' => 3000.00, 'is_active' => true],
            ['name' => 'Mobile App Development', 'duration' => '4 months', 'fees' => 2000.00, 'is_active' => true],
            ['name' => 'UI/UX Design', 'duration' => '2 months', 'fees' => 1200.00, 'is_active' => true],
            ['name' => 'Cloud Fundamentals', 'duration' => '1 month', 'fees' => 800.00, 'is_active' => false],
        ];

        foreach ($courses as $c) {
            Course::create($c);
        }
    }
}
