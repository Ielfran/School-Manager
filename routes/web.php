<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//For entries
Route::get('/entries', function () {
    return view('pages.entries');
})->name('pages.overview');


Route::prefix('entries')->group(function () {
    Route::get('/addStudent', [StudentController::class, 'create'])->name('entries.addStudent');
    Route::get('/addClass', [ClassController::class, 'create'])->name('entries.addClass');
    Route::get('/addClassroom', [ClassroomController::class, 'create'])->name('entries.addClassroom');
    Route::get('/addTeacher', [TeacherController::class, 'create'])->name('entries.addTeacher');
    Route::get('/addBooks', [BookController::class, 'create'])->name('entries.addBooks');
    Route::get('/addSubject', [SubjectController::class, 'create'])->name('entries.addSubject');
    Route::get('/addExam', [ExamController::class, 'create'])->name('entries.addExam');
});

Route::prefix('entries')->group(function () {
    // Form submission route
    Route::post('/addStudent', [StudentController::class, 'store'])->name('entries.addStudent');
    Route::post('/addTeacher', [TeacherController::class, 'store'])->name('entries.addTeacher');
    Route::post('/addClass', [ClassController::class, 'store'])->name('entries.addClass.store');
    Route::post('/addSubject', [SubjectController::class, 'store'])->name('entries.addSubject.store');
    Route::post('/addBooks', [BookController::class, 'store'])->name('entries.addBooks.store');
    Route::post('/addClassroom', [ClassroomController::class, 'store'])->name('entries.addClassroom.store');
    Route::post('/addExam', [ExamController::class, 'store'])->name('entries.addExam.store');
});



//for information
Route::get('/information', function () {
    return view('pages.information');
})->name('pages.information');

Route::middleware(['auth'])->prefix('information')->group(function () {
    Route::get('/seeStudent', [StudentController::class, 'index'])->name('information.seeStudent');
    Route::get('/seeStudent/{id}', [StudentController::class, 'show'])->name('information.showStudent.show');

    Route::get('/seeTeacher', [TeacherController::class, 'index'])->name('information.seeTeacher');
    Route::get('/seeTeacher/{id}', [TeacherController::class, 'show'])->name('information.showTeacher.show');

    Route::get('/seeSubject', [SubjectController::class, 'index'])->name('information.seeSubject');
    Route::get('/seeSubject/{id}', [SubjectController::class, 'show'])->name('information.showSubject.show');

    Route::get('/seeClass', [ClassController::class, 'index'])->name('information.seeClass');
    Route::get('/seeClass/{id}', [ClassController::class, 'show'])->name('information.showClass.show');

    Route::get('/seeClassroom', [ClassroomController::class, 'index'])->name('information.seeClassroom');
    Route::get('/seeClassroom/{id}', [ClassroomController::class, 'show'])->name('information.showClassroom.show');

    Route::get('/seeBooks', [BookController::class, 'index'])->name('information.seeBooks');
    Route::get('/seeBooks/{id}', [BookController::class, 'show'])->name('information.showBooks.show');

    Route::get('/seeExam', [ExamController::class, 'index'])->name('information.seeExam');
    Route::get('/seeExam/{id}', [ExamController::class, 'show'])->name('information.showExam.show');
});

require __DIR__.'/auth.php';