<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\NoteController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isTeacher;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', function () {return view('auth.login');})->name('login');

Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('isAdmin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function(){
            return view('admin.dashboard');
        })->name('dashboard');

    Route::prefix('/teachers')->name('teachers.')->group(function(){
        Route::get('/', [TeacherController::class, 'index'])->name('index');
        Route::get('/create', [TeacherController::class, 'create'])->name('create');
        Route::post('/store', [TeacherController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TeacherController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [TeacherController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [TeacherController::class, 'destroy'])->name('delete');
    });

    Route::prefix('/students')->name('students.')->group(function(){
        Route::get('/', [App\Http\Controllers\StudentController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\StudentController::class, 'create'])->name('create');
        Route::post('/store', [App\Http\Controllers\StudentController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [App\Http\Controllers\StudentController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('delete');
    });
});

Route::middleware('isTeacher')->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', function(){
            return view('teacher.dashboard');
        })->name('dashboard');

    Route::prefix('/notes')->name('notes.')->group(function(){
        Route::get('/', [App\Http\Controllers\NoteController::class, 'index'])->name('index');
        Route::get('/{id}/show', [App\Http\Controllers\NoteController::class, 'show'])->name('show');
        Route::get('/create', [App\Http\Controllers\NoteController::class, 'create'])->name('create');
        Route::post('/store', [App\Http\Controllers\NoteController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [App\Http\Controllers\NoteController::class, 'edit'])->name('edit');
        Route::put('/{id}/update', [App\Http\Controllers\NoteController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [App\Http\Controllers\NoteController::class, 'destroy'])->name('delete');
    });
});
