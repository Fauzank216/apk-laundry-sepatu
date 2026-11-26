<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransactionOnlineController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

//public route
Route::get('/', function () {
    return view('welcome');
})->name('home');

//login, register & logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});

Route::middleware('auth')->group(function () {
    Route::get('/me', function () {
        return view('customer.profile');
    })->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

    //API route
    Route::get('/api/customers', [CustomerController::class, 'search']);
    Route::get('/api/services', [ServiceController::class, 'search']);
    Route::get('/api/users', [UserController::class, 'search']);
    Route::POST('/api/transactions', [TransactionController::class, 'store']);
    Route::get('/api/transactions', [HistoryController::class, 'getData']);
    Route::get('/api/report', [ReportController::class, 'index']);
});

Route::get('/vouchers', function () {
    return view('admin.vouchers.index');
})->name('vouchers.index');

// staff & admin route
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::get("/report/unduh", [ReportController::class, 'printReport'])->name("report.unduh");
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions-online', [TransactionOnlineController::class, 'index'])->name('transactions.online');
    Route::resource('/users', UserController::class);
    Route::resource('/services', ServiceController::class);
    Route::resource('/customers', CustomerController::class);
    Route::resource('/transactions', TransactionController::class);
});
