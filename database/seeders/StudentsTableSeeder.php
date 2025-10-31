<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\StudentAddress;
use App\Models\Course;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class StudentsTableSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $courseIds = Course::pluck('id')->toArray();
        if (empty($courseIds)) {
            // nothing to do without courses
            return;
        }

        // create ~50 students
        for ($i = 0; $i < 50; $i++) {
            $courseId = $faker->randomElement($courseIds);
            $status = $faker->randomElement(['pending', 'approved', 'rejected']);
            $remark = $status === 'rejected' ? $faker->sentence() : null;
            $remarkAt = $remark ? now()->subDays(rand(0, 10)) : null;

            $student = Student::create([
                'name' => $faker->name(),
                'email' => $faker->optional()->safeEmail(),
                'mobile' => $faker->unique()->numerify('9#########'),
                'course_id' => $courseId,
                'registration_date' => $faker->dateTimeBetween('-90 days', 'now')->format('Y-m-d'),
                'status' => $status,
                'remark' => $remark,
                'remark_at' => $remarkAt,
            ]);

            // add 1..3 addresses
            $addrCount = rand(1, 3);
            for ($j = 0; $j < $addrCount; $j++) {
                StudentAddress::create([
                    'student_id' => $student->id,
                    'village' => $faker->city(),
                    'address' => $faker->address(),
                ]);
            }
        }
    }
}
