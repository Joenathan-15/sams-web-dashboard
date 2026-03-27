<?php

use App\Http\Middleware\AdminOnlyAccess;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::livewire('/login', 'pages.auth.login')->name('login')->middleware('guest');

Route::post('/logout', function (Request $request) {
    $request->session()->invalidate();
    Auth::logout();
    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::middleware('auth', AdminOnlyAccess::class)->prefix('admin')->group(function () {
    Route::livewire('/dashboard', 'pages.admin.dashboard')->name('dashboard');
    Route::livewire('/grades', 'pages.admin.grades')->name('grades');

    Route::prefix("/account")->group(function () {
        Route::livewire('/chief', 'pages.admin.account.chief')->name('account.chief');
        Route::prefix('/employee')->group(function () {
            Route::livewire('/', 'pages.admin.account.employee')->name('account.employee');
            Route::livewire("/{id}/edit", 'pages.admin.account.employee-edit')->name('account.employee.edit');
        });
    });

    Route::prefix("/stash")->group(function () {
        Route::livewire("/deposit", 'pages.admin.stash.deposit')->name('stash.deposits');
        Route::livewire("/withdraw", 'pages.admin.stash.withdraw')->name('stash.withdraw');
    });

    Route::prefix("/salary")->group(function () {
        Route::livewire("/", 'pages.admin.salary.salary-index')->name('salary');
    });
});

Route::livewire('/account', 'pages.settings')->name('account')->middleware('auth');

Route::middleware('auth')->prefix('/user')->group(function () {
    Route::livewire('/dashboard', 'pages.user.dashboard')->name('user.dashboard');
    Route::livewire('/stash', 'pages.user.stash')->name("user.stash");
    Route::prefix("/attandance")->group(function () {
        Route::livewire('/', 'pages.user.attandance.attandance')->name('user.attandance');
        Route::livewire('/{id}', 'pages.user.attandance.details-attandance')->name('user.attandance.details');
    });
});
