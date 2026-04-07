<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Course $course = null)
    {
        if ($course) {
            $enrollments = $course->enrollments()->with('student')->get();
            return view('enrollments.index', compact('course', 'enrollments'));
        }

        $enrollments = Enrollment::with('course', 'student')->paginate(10);
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $courses = Course::published()->get();
        return view('enrollments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // Check if student already exists
        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name]
        );

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('course_id', $request->course_id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->back()->with('error', 'Học viên đã đăng ký khóa học này.');
        }

        Enrollment::create([
            'course_id' => $request->course_id,
            'student_id' => $student->id,
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Đăng ký khóa học thành công.');
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load('course', 'student');
        return view('enrollments.show', compact('enrollment'));
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->back()->with('success', 'Đăng ký đã được hủy thành công.');
    }
}