<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', function () {
    return view('students.index', ['students' => Student::all()]);
})->name('students.index');

Route::get('/students/create', function () {
    return view('students.create');
})->name('students.create');

Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);

    return redirect()->route('students.index')->with('success', 'Student created successfully!');
})->name('students.store');

Route::get('/students/{id}', function ($id) {
    return view('students.show', ['student' => Student::findOrFail($id)]);
})->name('students.show');

Route::get('/students/{id}/edit', function ($id) {
    return view('students.edit', ['student' => Student::findOrFail($id)]);
})->name('students.edit');

Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email,' . $student->id,
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
});

Route::delete('/students/{id}', function ($id) {
    Student::findOrFail($id)->delete();

    return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
})->name('students.destroy');

Route::get('/courses', function () {
    return view('courses.index', ['courses' => Course::all()]);
})->name('courses.index');

Route::get('/courses/create', function () {
    return view('courses.create');
})->name('courses.create');

Route::post('/courses', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'nullable|boolean',
    ]);
    $validated['is_active'] = $request->boolean('is_active');

    Course::create($validated);

    return redirect()->route('courses.index')->with('success', 'Course created successfully!');
})->name('courses.store');

Route::get('/courses/{id}', function ($id) {
    return view('courses.show', ['course' => Course::findOrFail($id)]);
})->name('courses.show');

Route::get('/courses/{id}/edit', function ($id) {
    return view('courses.edit', ['course' => Course::findOrFail($id)]);
})->name('courses.edit');

Route::put('/courses/{id}', function (Request $request, $id) {
    $course = Course::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'nullable|boolean',
    ]);
    $validated['is_active'] = $request->boolean('is_active');
    $course->update($validated);

    return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
});

Route::delete('/courses/{id}', function ($id) {
    Course::findOrFail($id)->delete();

    return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
})->name('courses.destroy');
