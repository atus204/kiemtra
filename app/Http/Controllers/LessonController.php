<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
        ]);

        $course->lessons()->create($request->only(['title', 'content', 'video_url', 'order']));

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã được tạo thành công.');
    }

    public function show(Course $course, Lesson $lesson)
    {
        return view('lessons.show', compact('course', 'lesson'));
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'order' => 'nullable|integer|min:0',
        ]);

        $lesson->update($request->only(['title', 'content', 'video_url', 'order']));

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã được cập nhật thành công.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Bài học đã được xóa thành công.');
    }
}