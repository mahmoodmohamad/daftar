<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HouseholdRequestController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoIdeaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::view('projects', 'projects')->name('projects.index');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('search', SearchController::class)->name('search');
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::view('more', 'more')->name('more');

    Route::resource('expenses', ExpenseController::class)->except('show');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('notes', NoteController::class)->except('show');
    Route::resource('reminders', ReminderController::class)->except('show');
    Route::resource('books', BookController::class)->except('show');
    Route::resource('ideas', VideoIdeaController::class)->except('show');
    Route::resource('applications', JobApplicationController::class)->except('show');
    Route::resource('habits', HabitController::class)->except('show');
    Route::resource('subscriptions', SubscriptionController::class)->except('show');
    Route::resource('household', HouseholdRequestController::class)
        ->parameters(['household' => 'householdRequest'])
        ->except('show');

    Route::post('reminders/{reminder}/toggle', [ReminderController::class, 'toggle'])->name('reminders.toggle');
    Route::post('habits/{habit}/toggle', [HabitController::class, 'toggle'])->name('habits.toggle');
    Route::post('household/{householdRequest}/convert', [HouseholdRequestController::class, 'convert'])->name('household.convert');

    Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    Route::middleware('admin')->group(function (): void {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::post('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });

    Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::put('budgets', [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('budgets', [BudgetController::class, 'destroy'])->name('budgets.destroy');
});

Route::view('offline', 'offline')->name('offline');
