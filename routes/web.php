<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
/* ---------------------------------- ADMIN --------------------------------- */
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\BillsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\DashboardsController;
use App\Http\Controllers\Admin\LogActivities;
use App\Http\Controllers\Admin\ManualPaymentsController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PostCategoriesController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\Profile\ProfileAdminController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StudentsController;
use App\Http\Controllers\Admin\UsersController;
/* ---------------------------------- USERS --------------------------------- */
use App\Http\Controllers\User\ManualPaymentController;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\User\BillController;
use App\Http\Controllers\User\HomePageController;
use App\Http\Controllers\User\PostUserController;
use App\Http\Controllers\User\StudentController;
use App\Http\Controllers\User\UserNotificationController;
use App\Http\Controllers\User\UserProfileController;
/* ------------------------------ DEFAULT ROUTE ----------------------------- */
use App\Http\Controllers\WelcomeController;

Route::get('/', function () {
    return view('welcome');
});

/* ------------------------------- ADMIN ROUTE ------------------------------ */
Route::middleware(['auth', 'role:administrator'])->prefix('/administrator')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardsController::class, 'index'])->name('dashboard');

    // Profile
    Route::prefix('/profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileAdminController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileAdminController::class, 'update'])->name('update');
        Route::delete('/', [ProfileAdminController::class, 'destroy'])->name('destroy');
    });

    // Route Bill Delete / Export
    Route::delete('/bill/delete-all', [BillsController::class, 'destroyAll'])->name('bill.destroyAll');
    Route::get('/bill/export-excel', [BillsController::class, 'exportExcel'])->name('bill.exportExcel');

    // Route Verify / Rejected Payment
    Route::get('/payments/export-excel', [ManualPaymentsController::class, 'exportExcel'])->name('payment.exportExcel');
    Route::patch('/payments/{id}/verify', [ManualPaymentsController::class, 'verify'])->name('payment.verify');
    Route::patch('/payments/{id}/reject', [ManualPaymentsController::class, 'reject'])->name('payment.reject');

    // Route Delete All Logs Data
    Route::delete('/log/delete-all', [LogActivities::class, 'destroyAll'])->name('log.destroyAll');

    // Route Delete All Notifications
    Route::delete('/notification/delete-all', [NotificationController::class, 'destroyAll'])->name('notif.destroyAll');

    // Route Student Export / Delete All
    Route::delete('/student/delete-all', [StudentsController::class, 'destroyAll'])->name('student.destroyAll');
    Route::get('/student/export-excel', [StudentsController::class, 'exportExcel'])->name('student.exportExcel');

    // Route User Export
    Route::get('/user/export-excel', [UsersController::class, 'exportExcel'])->name('user.exportExcel');

    // Resources
    Route::resources([
        'bill' => BillsController::class,
        'category' => CategoriesController::class,
        'service' => ServiceController::class,
        'manual-payment' => ManualPaymentsController::class,
        'student' => StudentsController::class,
        'user' => UsersController::class,
        'bank' => BankAccountController::class,
        'post' => PostController::class,
        'post-category' => PostCategoriesController::class,
        'log' => LogActivities::class,
    ]);
});


/* ------------------------------- USER ROUTE ------------------------------- */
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
        Route::get('/qrcodes/{id}', [StudentController::class, 'generateStudentQR'])->name('generateStudentQR');
    });

    // Bill Route
    Route::prefix('/bills')->name('user.bill.')->group(function () {
        Route::get('/show', [BillController::class, 'show'])->name('show-all');
    });

    // Payment Route
    Route::prefix('/manual-payment')->name('user.payment.')->group(function () {
        Route::get('/', [ManualPaymentController::class, 'show'])->name('show');
        Route::get('/form/{bill}', [ManualPaymentController::class, 'form'])->name('form');
        Route::post('/store', [ManualPaymentController::class, 'store'])->name('store');
        Route::get('/history/{id}', [ManualPaymentController::class, 'showHistoryPayment'])->name('show-history');
        Route::get('/history/{id}/download', [ManualPaymentController::class, 'download'])->name('download');
        Route::get('/invoice/bill/{bill}', [ManualPaymentController::class, 'invoicePaidBill'])->name('invoicePaidBill');
        Route::get('/invoice/received-payment/{payment}', [ManualPaymentController::class, 'invoiceVerifiedPayment'])->name('invoiceVerifiedPayment');
    });

    // Post Content Route User
    Route::prefix('/information')->name('user.content.')->group(function () {
        Route::get('/post/{id}', [PostUserController::class, 'show'])->name('show');
    });

    // Notification Route User
    Route::prefix('/notification')->name('user.notification.')->group(function () {
        Route::get('/', [UserNotificationController::class, 'show'])->name('show');
        Route::post('/mark-all-read', [UserNotificationController::class, 'markAllRead'])->name('markAllRead');
        Route::delete('/delete-all', [UserNotificationController::class, 'deleteAllNotifications'])->name('deleteAll');
        Route::delete('/delete/{id}', [UserNotificationController::class, 'deleteNotification'])->name('delete');
    });
});

/* ------------------------------- OTHER ROUTE ------------------------------ */
Route::view('/terms', 'terms')->name('terms');

Route::get('/guide', function () {
    return view('guide');
});

/* ---------------------------- BILLS ROUTE CHECK --------------------------- */
Route::get('/bills/search', [WelcomeController::class, 'searchBills'])->name('bills.search.ajax');

/* ----------------------------- REDIRECT ROLES ----------------------------- */
Route::get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'administrator' => redirect()->route('admin.dashboard'),
        'user' => redirect()->route('user.home.view'),
        default => abort(403, 'Role tidak dikenal'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__ . '/auth.php';
