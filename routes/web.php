<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher.index');
Route::get('/teacher/create', [TeacherController::class, 'create'])->name('teacher.create');
Route::post('/teacher', [TeacherController::class, 'store'])->name('teacher.store');
Route::get('/teacher/{id}/edit', [TeacherController::class, 'edit'])->name('teacher.edit');
Route::put('/teacher', [TeacherController::class, 'update'])->name('teacher.update');
Route::delete('/teacher/{id}', [TeacherController::class, 'destroy'])->name('teacher.destroy');