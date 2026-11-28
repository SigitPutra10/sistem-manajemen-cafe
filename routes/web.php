<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::withCount('menus')->get();
    $menus = Menu::with('category')
        ->where('is_available', true)
        ->latest()
        ->take(8)
        ->get();

    return view('welcome', compact('categories', 'menus'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Area Khusus Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');

        // Manajemen Akun Kasir (Raffi)
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');
        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // Manajemen Kategori Menu (Sigit)
        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // Manajemen Menu (Nabila)
        Route::resource('menus', MenuController::class);
        Route::patch('menus/{menu}/toggle-availability', [MenuController::class, 'toggleAvailability'])
            ->name('menus.toggle-availability');

        // Laporan & Export PDF/Excel (Sigit)
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.pdf');
        Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])
            ->name('reports.excel');
    });

    // Area Khusus Kasir (Admin juga boleh akses jika perlu)
    Route::middleware('role:kasir,admin')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');
        Route::get('/pos', [TransactionController::class, 'pos'])->name('pos');
        Route::post('/pos', [TransactionController::class, 'store'])->name('store');
        Route::get('/struk/{id}', [TransactionController::class, 'struk'])->name('struk');
        Route::get('/antrean', [TransactionController::class, 'antrean'])->name('antrean');
        Route::patch('/antrean/{id}/selesai', [TransactionController::class, 'selesai'])->name('selesai');
    });
});