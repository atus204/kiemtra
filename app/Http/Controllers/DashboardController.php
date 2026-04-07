<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalEnrollments = Enrollment::count();
        $totalRevenue = Enrollment::with('course')->get()->sum(function ($enrollment) {
            return $enrollment->course->price;
        });

        $mostPopularCourse = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->first();

        $recentCourses = Course::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalEnrollments',
            'totalRevenue',
            'mostPopularCourse',
            'recentCourses'
        ));
    }
}