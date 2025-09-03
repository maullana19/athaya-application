<?php

use App\Http\Controllers\Admin\AccountBankController;
use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\Content\ContentController;
use App\Http\Controllers\Admin\LogActivityController;
use App\Http\Controllers\Admin\PaymentManualsController;
use App\Http\Controllers\Admin\StudentDataController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\Profile\ProfileAdminController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UserFullController;
use App\Http\Controllers\ManualPaymentController;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\User\HomePageController;
use App\Http\Controllers\User\StudentController;
use App\Http\Controllers\User\UserProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:administrator', 'throttle:60,1'])->group(function () {
    // Dashboard Admin Route
    Route::get('/administrator/dashboard', [AdminController::class, 'index'])->name('admin.dashboard.view');

    // Profile Admin Route
    Route::prefix('/administrator/profile')->name('admin.profile.')->group(function () {
        Route::get('/', [ProfileAdminController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileAdminController::class, 'update'])->name('update');
        Route::delete('/', [ProfileAdminController::class, 'destroy'])->name('destroy');
    });

    // Route category
    Route::prefix('/administrator/categories')->name('admin.categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('show');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Route Service
    Route::prefix('/administrator/services')->name('admin.service.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('show');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::put('/{id}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('destroy');
    });

    // Bill Management Routes
    Route::prefix('/administrator/bills')->name('admin.bill.')->group(function () {
        Route::get('/', [BillController::class, 'index'])->name('show');
        Route::post('/', [BillController::class, 'store'])->name('store');
        Route::put('/{id}', [BillController::class, 'update'])->name('update');
        Route::put('/{bill}/update-status', [BillController::class, 'updateStatus'])->name('updateStatus');
        Route::delete('/{id}', [BillController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('/administrator/payments')->name('admin.payment.')->group(function () {
        Route::get('/', [PaymentManualsController::class, 'index'])->name('show');
        Route::post('/', [PaymentManualsController::class, 'store'])->name('store');
        Route::put('/{id}', [PaymentManualsController::class, 'update'])->name('update');
        Route::delete('/{id}', [PaymentManualsController::class, 'destroy'])->name('destroy');

        Route::put('/{manualPayment}/status-update', [PaymentManualsController::class, 'updateStatus'])->name('updateStatus');
    });

    // Student Management Routes
    Route::prefix('/administrator/students')->name('admin.student.')->group(function () {
        Route::get('/', [StudentDataController::class, 'index'])->name('show');
        Route::post('/', [StudentDataController::class, 'store'])->name('store');
        Route::put('/{id}', [StudentDataController::class, 'update'])->name('update');
        Route::delete('/{id}', [StudentDataController::class, 'destroy'])->name('destroy');
    });

    // User Management Routes
    Route::prefix('/administrator/users')->name('admin.user.')->group(function () {
        Route::get('/', [UserFullController::class, 'index'])->name('show');
    });

    // Account Bank Routes
    Route::prefix('/administrator/bank-account')->name('admin.bank.')->group(function () {
        Route::get('/', [AccountBankController::class, 'index'])->name('show');
        Route::post('/', [AccountBankController::class, 'store'])->name('store');
        Route::post('/{id}/status', [AccountBankController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{id}', [AccountBankController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('/administrator/content')->name('admin.content.')->group(function () {
        Route::get('/', [ContentController::class, 'index'])->name('view');
    });

    // Log Activity Routes (READ-ONLY for security)
    Route::prefix('/administrator/logs')->name('admin.log-activity.')->group(function () {
        Route::get('/', [LogActivityController::class, 'index'])->name('view');
        Route::get('/{log}', [LogActivityController::class, 'show'])->name('show');
    });
});

// User Routes - Enhanced Security
Route::middleware(['auth', 'verified', 'role:user', 'throttle:120,1'])->group(function () {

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

    // Payments Manuals
    Route::get('/payment/manual/{bill}/form', [ManualPaymentController::class, 'form'])->name('payment.manual.form');
    Route::post('/payment/manual/store', [ManualPaymentController::class, 'store'])->name('payment.manual.store');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/manual-payments', [ManualPaymentController::class, 'index'])->name('manual-payments.index');
        Route::post('/admin/manual-payments/{id}/validate', [ManualPaymentController::class, 'validatePayment'])->name('manual-payments.validate');
    });
});

// TERMS AND PRIVACY
Route::view('/terms', 'terms')->name('terms');
Route::view('/privacy', 'privacy')->name('privacy');


Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'administrator' => redirect()->route('admin.dashboard.view'),
        'user' => redirect()->route('user.home.view'),
        default => abort(403, 'Role tidak dikenal'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__ . '/auth.php';
