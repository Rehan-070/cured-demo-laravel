<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
 
// Public Routes
Route::get('/ragister', [AuthController::class, 'ragister'])->name('ragister');
Route::post('/register/store', [AuthController::class, 'store'])->name('register.store');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login_check', [AuthController::class, 'login_check'])->name('login_check');



// Protected Routes - Requires Authentication
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [StudentController::class, 'home'])->name('index');
    Route::get('/table', [AuthController::class, 'index'])->name('table');

    Route::delete('/index/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    Route::get('/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
    Route::put('/student/{id}', [StudentController::class, 'update'])->name('student.update');

    // Department Routes
   // Department Routes
    Route::get('/d_table', [DepartmentController::class, 'd_table'])->name('d_table');
    Route::get('/create', [StudentdController::class, 'create'])->name('create');

    Route::get('/sd_table', [StudentdController::class, 'sd_table'])->name('sd_table');
    Route::post('/sd_store', [StudentdController::class, 'store'])->name('sd_store');
    Route::delete('/sd_destroy/{id}', [StudentdController::class, 'destroy'])->name('sd_destroy');

    Route::get('/d_new', [DepartmentController::class, 'd_new'])->name('d_new');
    Route::post('/d_store', [DepartmentController::class, 'd_store'])->name('d_store');

    // ✅ New Edit Route
    Route::get('/department/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');

    Route::put('/department/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::delete('/department/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');

});
