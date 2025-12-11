<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/teachers',[TeacherController::class,'index'])->name('teachers.index');
Route::get('/teachers/create',[TeacherController::class,'create'])->name('teacher/create');
Route::post('/teachers/store',[TeacherController::class,'store'])->name('teachers.store');
Route::get('/teachers/edit/{id}',[TeacherController::class,'edit'])->name('teachers.edit');
Route::post('/teachers/update/{id}',[TeacherController::class,'update'])->name('teachers.update');
Route::get('/teachers/destroy/{id}',[TeacherController::class,'destroy'])->name('teachers.destroy');