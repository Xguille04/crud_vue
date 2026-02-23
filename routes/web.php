<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LanguageController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

// 🏠 1. Ruta de la Landing Page o Redirección
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('students.index');
    }

    return Inertia::render('Landing', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

// 🚩 2. Ruta para cambiar el idioma (El nombre aquí soluciona el error de Ziggy)
Route::get('language/{lang}', [LanguageController::class, 'switch'])->name('language.switch');

// 🛡️ 3. Rutas protegidas (Requieren inicio de sesión)
Route::middleware(['auth', 'verified'])->group(function () {

    // Panel de Control
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // CRUD completo de Alumnos
    Route::resource('students', StudentController::class);
});

// 👤 4. Rutas de gestión del perfil (Proporcionadas por Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 5. Carga de las rutas de autenticación (Login, Registro, etc.)
require __DIR__.'/auth.php';
