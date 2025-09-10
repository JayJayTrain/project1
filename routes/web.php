<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Models\User;

Route::get('/users', function () {
    $users = User::all();
    return view('users.index', compact('users'));
})->middleware(['auth']); // only logged-in users can see

use App\Http\Controllers\LoanController;

Route::middleware(['auth'])->group(function () {
    Route::get('/apply-loan', [LoanController::class, 'create'])->name('loan.apply');
    Route::post('/apply-loan', [LoanController::class, 'store'])->name('loan.store');
});

use App\Http\Controllers\LoanApplicationController;

Route::get('/loan-applications', [LoanApplicationController::class, 'index'])
    ->name('loan-applications.index');

use App\Http\Controllers\AdminController;

Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

Route::post('/loan/{id}/evaluate', [LoanController::class, 'evaluateLoan'])
    ->name('loan.evaluate');

Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/applications', [AdminController::class, 'applications'])->name('admin.applications');
});

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

Route::put('/user/password', function (Request $request) {
    $request->validate([
        'current_password' => ['required', 'current_password'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = $request->user();
    $user->forceFill([
        'password' => Hash::make($request->password),
    ])->save();

    return back()->with('status', 'password-updated');
})->middleware(['auth'])->name('password.update');


