<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AccountBankController;
use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContentManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LogActivityController;
use App\Http\Controllers\Admin\PaymentManualsController;
use App\Http\Controllers\Admin\StudentDataController;
use App\Http\Controllers\Admin\Profile\ProfileAdminController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserFullController;

use App\Http\Controllers\User\ManualPaymentController;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\User\HomePageController;
use App\Http\Controllers\User\PostUserController;
use App\Http\Controllers\User\StudentController;
use App\Http\Controllers\User\UserProfileController;

use App\Http\Controllers\WelcomeController;
use Maatwebsite\Excel\Row;

Route::get('/', function () {
    return view('welcome');
});

// ADMINISTRATOR ROUTE
Route::middleware(['auth', 'role:administrator'])->group(function () {
    // Dashboard Admin Route
    Route::get('/administrator/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard.index');

    // Profile Admin Route
    Route::prefix('/administrator/profile')->name('admin.profile.')->group(function () {
        Route::get('/', [ProfileAdminController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileAdminController::class, 'update'])->name('update');
        Route::delete('/', [ProfileAdminController::class, 'destroy'])->name('destroy');
    });

    // Route category
    Route::prefix('/administrator/categories')->name('admin.categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Route Service
    Route::prefix('/administrator/services')->name('admin.service.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::put('/{id}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
    });

    // Bill Management Routes
    Route::prefix('/administrator/bills')->name('admin.bill.')->group(function () {
        Route::get('/', [BillController::class, 'index'])->name('index');
        Route::post('/', [BillController::class, 'store'])->name('store');
        Route::get('/export', [BillController::class, 'exportExcel'])->name('export');

        // Gunakan 'all' sebagai parameter khusus
        Route::delete('/all', [BillController::class, 'destroyAll'])->name('destroyAll');

        // Route dengan UUID pattern untuk memastikan tidak conflict
        Route::put('/{id}', [BillController::class, 'update'])->name('update')->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');
        Route::put('/{bill}/update-status', [BillController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [BillController::class, 'destroy'])->name('destroy')->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');
    });

    Route::prefix('/administrator/payments')->name('admin.payment.')->group(function () {
        Route::get('/', [PaymentManualsController::class, 'index'])->name('index');
        Route::post('/', [PaymentManualsController::class, 'store'])->name('store');
        // DELETE ALL DATA PAYMENTS
        Route::delete('/delete-all', [PaymentManualsController::class, 'destroyAll'])->name('destroyAll');
        Route::put('/{id}', [PaymentManualsController::class, 'update'])->name('update');
        Route::delete('/{id}', [PaymentManualsController::class, 'destroy'])->name('destroy');
        Route::put('/{manualPayment}/status-update', [PaymentManualsController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/export', [PaymentManualsController::class, 'exportExcel'])->name('export');
    });

    // Student Management Routes
    Route::prefix('/administrator/students')->name('admin.student.')->group(function () {
        Route::get('/', [StudentDataController::class, 'index'])->name('index');
        Route::post('/', [StudentDataController::class, 'store'])->name('store');
        // DELETE ALL DATA
        Route::delete('/delete-all', [StudentDataController::class, 'destroyAll'])->name('destroyAll');
        Route::put('/{id}', [StudentDataController::class, 'update'])->name('update');
        Route::delete('/{id}', [StudentDataController::class, 'destroy'])->name('destroy');
        Route::get('/export', [StudentDataController::class, 'exportExcel'])->name('export');
    });

    // User Management Routes
    Route::prefix('/administrator/users')->name('admin.user.')->group(function () {
        Route::get('/', [UserFullController::class, 'index'])->name('index');
        Route::delete('/{id}', [UserFullController::class, 'destroy'])->name('destroy');
        Route::get('/export', [UserFullController::class, 'exportExcel'])->name('export');
    });

    // Account Bank Routes
    Route::prefix('/administrator/bank-account')->name('admin.bank.')->group(function () {
        Route::get('/', [AccountBankController::class, 'index'])->name('index');
        Route::post('/', [AccountBankController::class, 'store'])->name('store');
        Route::post('/{id}/status', [AccountBankController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{id}', [AccountBankController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('/administrator/category-post')->name('admin.category-post.')->group(function () {
        Route::post('/', [ContentManagementController::class, 'addCategoryPost'])->name('addCategoryPost');
    });

    Route::prefix('/administrator/content')->name('admin.content.')->group(function () {
        Route::get('/', [ContentManagementController::class, 'index'])->name('index');
        Route::post('/', [ContentManagementController::class, 'store'])->name('store');
        Route::put('/{id}', [ContentManagementController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContentManagementController::class, 'destroy'])->name('destroy');
    });

    // Log Activity Routes (READ-ONLY for security)
    Route::prefix('/administrator/logs')->name('admin.log-activity.')->group(function () {
        Route::get('/', [LogActivityController::class, 'index'])->name('view');
        Route::delete('/delete-all', [LogActivityController::class, 'destroyAll'])->name('destroyAll');
        Route::get('/{log}', [LogActivityController::class, 'show'])->name('show');
    });
});

// USER ROUTE
Route::middleware(['auth', 'verified', 'role:user'])->group(function () {

    // Profile
    Route::prefix('/profile')->name('user.profile.')->group(function () {
        Route::get('/', [UserProfileController::class, 'show'])->name('show');
        Route::get('/edit', [UserProfileController::class, 'edit'])->name('edit');
        Route::put('/', [UserProfileController::class, 'update'])->name('update');
        Route::post('/create', [UserProfileController::class, 'createProfile'])->name('create');
        Route::delete('/', [UserProfileController::class, 'deleteProfile'])->name('delete');
    });

    // Home Route
    Route::get('/home', [HomePageController::class, 'index'])->name('user.home.view');

    // About Route
    Route::get('/about', [AboutController::class, 'index'])->name('user.about.view');

    // Student Route
    Route::prefix('/student')->name('user.student.')->group(function () {
        Route::get('/show/{id}', [StudentController::class, 'show'])->name('show');
        Route::get('/form', [StudentController::class, 'form'])->name('form');
        Route::post('/create', [StudentController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [StudentController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [StudentController::class, 'destroy'])->name('destroy');
    });

    // Payment Route
    Route::prefix('/manual-payment')->name('user.payment.')->group(function () {
        Route::get('/form/{bill}', [ManualPaymentController::class, 'form'])->name('form');
        Route::post('/store', [ManualPaymentController::class, 'store'])->name('store');
        Route::get('/history/{id}', [ManualPaymentController::class, 'showHistoryPayment'])->name('show-history');
        Route::get('/history/{id}/download', [ManualPaymentController::class, 'download'])->name('download');
    });

    // Post Content Route User
    Route::prefix('/information')->name('user.content.')->group(function () {
        Route::get('/post/{id}', [PostUserController::class, 'show'])->name('show');
    });
});

// TERMS AND PRIVACY
Route::view('/terms', 'terms')->name('terms');
Route::view('/privacy', 'privacy')->name('privacy');

// BILL CHECK STUDENT
Route::get('/bills/search', [WelcomeController::class, 'searchAjax'])->name('bills.search.ajax');



Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'administrator' => redirect()->route('admin.dashboard.index'),
        'user' => redirect()->route('user.home.view'),
        default => abort(403, 'Role tidak dikenal'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__ . '/auth.php';
