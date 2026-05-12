<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\SurveyController as UserSurveyController;

/*
|--------------------------------------------------------------------------
| Welcome page — public, no auth required
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

/*
|--------------------------------------------------------------------------
| After login Breeze redirects here — we send by role
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function () {
    $role = Auth::user()->role ?? 'user';
    return $role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('surveys.index');
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| User (Respondent) Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/surveys', [UserSurveyController::class, 'index'])->name('surveys.index');
    Route::get('/surveys/{survey}', [UserSurveyController::class, 'show'])->name('surveys.show');
    Route::post('/surveys/{survey}/submit', [UserSurveyController::class, 'submit'])->name('surveys.submit');
    Route::get('/surveys/{survey}/thankyou', [UserSurveyController::class, 'thankyou'])->name('surveys.thankyou');
    Route::get('/my-surveys', [UserSurveyController::class, 'mySurveys'])->name('surveys.mine');
});

/*
|--------------------------------------------------------------------------
| Breeze auth routes (login, register, logout, etc.)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';