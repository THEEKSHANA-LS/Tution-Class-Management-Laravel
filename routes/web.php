<?php

// routes/web.php
use App\Http\Controllers\TutionClassController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('classes', TutionClassController::class);
Route::resource('students', StudentController::class);