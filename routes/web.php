<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Response;

// Home redirect
Route::get('/', function(){ return redirect()->route('students.index'); });

// Courses
Route::get('/courses', [CourseController::class,'index'])->name('courses.index');
Route::post('/courses', [CourseController::class,'store'])->name('courses.store');
Route::put('/courses/{course}', [CourseController::class,'update'])->name('courses.update');
Route::delete('/courses/{course}', [CourseController::class,'destroy'])->name('courses.destroy');
Route::get('/courses/{course}/details', [CourseController::class,'details'])->name('courses.details');

// Students
Route::get('/students/create', [StudentController::class,'create'])->name('students.create');
Route::post('/students', [StudentController::class,'store'])->name('students.store');
Route::get('/students', [StudentController::class,'index'])->name('students.index');
Route::get('/students/filter', [StudentController::class,'filter'])->name('students.filter');

// Admin actions
Route::post('/admin/students/{student}/approve', [AdminController::class,'approve'])->name('admin.students.approve');
Route::post('/admin/students/{student}/reject', [AdminController::class,'reject'])->name('admin.students.reject');

// --- Added: local-only helper routes for testing and evaluation docs ---
if (App::environment('local') || env('APP_DEBUG')) {
    // Run seeders via browser (development only)
    Route::get('/run-seeders', function () {
        // run DatabaseSeeder (force to bypass confirmation in some envs)
        Artisan::call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);
        return redirect('/')->with('success', 'Seeders executed.');
    })->name('run.seeders');

    // Simple route to view evaluation criteria markdown (served as HTML)
    Route::get('/evaluation', function () {
        $path = base_path('docs/EVALUATION.md');
        if (! file_exists($path)) {
            abort(404);
        }
        $txt = file_get_contents($path);
        $html = '<div class="container mt-4"><pre style="white-space:pre-wrap;">'.htmlspecialchars($txt).'</pre></div>';
        return Response::make($html, 200)->header('Content-Type', 'text/html');
    })->name('evaluation');
}
