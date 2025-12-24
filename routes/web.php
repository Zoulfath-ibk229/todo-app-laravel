<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Page d'accueil (toujours visible)
Route::get('/', function () {
    return view('welcome');
});

// ==================== AUTH MANUELLE ====================

// Formulaire de connexion
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Traitement du login
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login'])->name('login.submit');

// Formulaire d'inscription
Route::get('/register', function () {
    return view('auth.register');
});

// Traitement de l'inscription
Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    Auth::login($user);

    $request->session()->regenerate();

    return redirect('/tasks');
});

// Déconnexion
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ==================== TÂCHES (protégées) ====================
Route::middleware('auth')->prefix('tasks')->group(function () {

    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

    Route::get('/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/', [TaskController::class, 'store'])->name('tasks.store');

    Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::match(['put', 'patch'], '/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Suppression multiple – POST + nom explicite
    Route::post('/bulk-delete', [TaskController::class, 'bulkDestroy'])->name('tasks.bulkDestroy');
});

