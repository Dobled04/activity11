<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\KitController;
use App\Http\Controllers\ComponentController;
use App\Http\Controllers\DemoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas para cursos
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/create', [CourseController::class, 'create'])->name('create');
    Route::get('/{id}', [CourseController::class, 'show'])->name('show');
});

// Rutas para kits de robótica
Route::prefix('kits')->name('kits.')->group(function () {
    Route::get('/', [KitController::class, 'index'])->name('index');
    Route::get('/create', [KitController::class, 'create'])->name('create');
    Route::get('/{id}', [KitController::class, 'show'])->name('show');
});

// Ruta para ver componentes
Route::get('/components', [ComponentController::class, 'index'])->name('components.index');

// Ruta de demostración
Route::get('/demo', [DemoController::class, 'index'])->name('demo');
