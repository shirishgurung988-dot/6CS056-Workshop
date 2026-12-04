<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', fn () => view('welcome'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('courses', CourseController::class);

    Route::get('/students/create', fn () => view('student.create'));
    Route::post('/students', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]);
        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    });
    Route::get('/students', fn () => view('student.list', ['students' => Student::all()]))
        ->name('students.index');
    Route::get('/students/{id}', function (string $id) {
        return view('student.detail', ['student' => Student::findOrFail($id)]);
    });
    Route::get('/students/{id}/edit', function (string $id) {
        return view('student.edit', ['student' => Student::findOrFail($id)]);
    });
    Route::put('/students/{id}', function (Request $request, string $id) {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]);
        $student->update($validated);

        return redirect('/students/'.$student->id)
            ->with('success', 'Student updated successfully!');
    });
    Route::delete('/students/{id}', function (string $id) {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/students')
            ->with('success', 'Student deleted successfully!');
    });
});
