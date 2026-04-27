<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\SurveyController as UserSurveyController;

/*
|--------------------------------------------------------------------------
| Root
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (!Auth::check()) return redirect()->route('login');
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('surveys.index');
});

/*
|--------------------------------------------------------------------------
| Breeze posts login here — we redirect by role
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
| NOTE: No role middleware here — RoleMiddleware handles the redirect
| so there is no loop. Auth middleware is enough.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/surveys', [UserSurveyController::class, 'index'])->name('surveys.index');
    Route::get('/surveys/{survey}', [UserSurveyController::class, 'show'])->name('surveys.show');
    Route::post('/surveys/{survey}/submit', [UserSurveyController::class, 'submit'])->name('surveys.submit');
    Route::get('/surveys/{survey}/thankyou', [UserSurveyController::class, 'thankyou'])->name('surveys.thankyou');
    Route::get('/my-surveys', [UserSurveyController::class, 'mySurveys'])->name('surveys.mine');
});

require __DIR__ . '/auth.php';