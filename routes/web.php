<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/choose-elective', [StudentController::class,'chooseElective'])->name('choose_elective');
Route::post('/students/store', [StudentController::class,'store'])->name('store');
// Route::get('/students/show', [StudentController::class, 'show'])->name('show');
//Route with parameter
Route::get('/students/show/{id}', [StudentController::class, 'show'])->name('show');

