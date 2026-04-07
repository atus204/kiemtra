<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Enrollment;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample courses
        $courses = [
            [
                'name' => 'Laravel Cơ Bản',
                'price' => 99.99,
                'description' => 'Khóa học Laravel từ cơ bản đến nâng cao',
                'status' => 'published',
            ],
            [
                'name' => 'PHP Nâng Cao',
                'price' => 149.99,
                'description' => 'Khóa học PHP nâng cao với các kỹ thuật hiện đại',
                'status' => 'published',
            ],
            [
                'name' => 'JavaScript ES6+',
                'price' => 79.99,
                'description' => 'Học JavaScript hiện đại với ES6+',
                'status' => 'draft',
            ],
            [
                'name' => 'React.js Cơ Bản',
                'price' => 129.99,
                'description' => 'Xây dựng ứng dụng web với React.js',
                'status' => 'published',
            ],
            [
                'name' => 'MySQL Database',
                'price' => 89.99,
                'description' => 'Quản trị và tối ưu hóa MySQL database',
                'status' => 'published',
            ],
        ];

        foreach ($courses as $courseData) {
            $courseData['slug'] = \Illuminate\Support\Str::slug($courseData['name']);
            $course = Course::create($courseData);

            // Create sample lessons for each course
            $lessons = [
                [
                    'title' => 'Giới thiệu khóa học',
                    'content' => 'Nội dung giới thiệu về khóa học ' . $course->name,
                    'order' => 1,
                ],
                [
                    'title' => 'Cài đặt môi trường',
                    'content' => 'Hướng dẫn cài đặt và cấu hình môi trường phát triển',
                    'order' => 2,
                ],
                [
                    'title' => 'Bài học đầu tiên',
                    'content' => 'Bắt đầu với kiến thức cơ bản',
                    'order' => 3,
                ],
            ];

            foreach ($lessons as $lessonData) {
                $course->lessons()->create($lessonData);
            }
        }

        // Create sample students
        $students = [
            ['name' => 'Nguyễn Văn A', 'email' => 'nguyenvana@example.com'],
            ['name' => 'Phan Anh Tú', 'email' => 'anhtu892004@gmail.com'],
        ];

        foreach ($students as $studentData) {
            Student::create($studentData);
        }

        // Create sample enrollments
        $courses = Course::all();
        $students = Student::all();

        foreach ($courses as $course) {
            // Enroll 2-3 random students per course
            $randomStudents = $students->random(rand(2, 3));
            foreach ($randomStudents as $student) {
                Enrollment::create([
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                ]);
            }
        }
    }
}
