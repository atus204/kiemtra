<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Courses routes
Route::resource('courses', CourseController::class);
Route::get('courses/{course}/restore', [CourseController::class, 'restore'])->name('courses.restore');
Route::delete('courses/{course}/force-delete', [CourseController::class, 'forceDelete'])->name('courses.force-delete');

// Lessons routes (nested under courses)
Route::resource('courses.lessons', LessonController::class)->shallow();

// Enrollments routes
Route::resource('enrollments', EnrollmentController::class)->except(['edit', 'update']);