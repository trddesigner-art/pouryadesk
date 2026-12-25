<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReceivedPaymentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ChartController;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;






// --------------------- مسیرهای اصلی برنامه ---------------------


//برای سرچ کردن اسم در فاکتور ها
Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');


// فاکتورها
Route::resource('invoices', InvoiceController::class);

// مشتری‌ها
Route::resource('customers', CustomerController::class);

// خدمات
Route::resource('services', ServiceController::class);

// هزینه‌ها
Route::resource('expenses', ExpenseController::class);
Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

// بانک‌ها
Route::resource('banks', BankController::class);
Route::get('/banks/balance', [BankController::class, 'balance'])->name('banks.balance');

// گزارش‌ها
Route::get('/reports/bank-balance', [ReportController::class, 'bankBalance'])->name('reports.bankBalance');
Route::get('/reports/charts', [ReportController::class, 'charts'])->name('reports.charts');

// دریافتی‌ها
Route::prefix('received-payments')->name('received-payments.')->group(function () {
    Route::get('/', [ReceivedPaymentController::class, 'index'])->name('index');
    Route::get('/create', [ReceivedPaymentController::class, 'create'])->name('create');
    Route::post('/', [ReceivedPaymentController::class, 'store'])->name('store');
});

// نمودارها
Route::get('/charts/monthly-income', [ChartController::class, 'getMonthlyIncomeData']);
Route::get('/charts/monthly-expense', [ChartController::class, 'getMonthlyExpenseData']);
Route::get('/charts/monthly-profit', [ChartController::class, 'monthlyProfit']);
Route::get('/charts/service-orders', [ChartController::class, 'serviceOrders']);
Route::get('/chart/service-orders', [ChartController::class, 'serviceOrdersPerMonth']);

// ----------------------------------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// فرم لاگین
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// ارسال اطلاعات لاگین
Route::post('/login', [LoginController::class, 'login']);

// خروج
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// محافظت از صفحه داشبورد
Route::get('/dashboard', function () {
    return view('layouts.app'); // همون صفحه اصلی خودت
})->middleware('auth');

Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('dashboard'); // ویوی داشبورد (پایین می‌سازیم)
})->name('dashboard');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('received-payments', ReceivedPaymentController::class)->except(['show']);

Route::get('/', function () {
    return redirect('/dashboard');
});




