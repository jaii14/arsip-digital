<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\OTPController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\SmmController;
use App\Http\Controllers\MouController;
use App\Http\Controllers\DukaController;
use App\Http\Controllers\DriverDireksiController;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest)
|--------------------------------------------------------------------------
*/

Route::get('/login', [OTPController::class, 'showLoginForm'])->name('login');
Route::post('/login', [OTPController::class, 'sendOTP']);
Route::get('/verify', [OTPController::class, 'showVerifyForm'])->name('verify');
Route::post('/verify', [OTPController::class, 'verifyOTP']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Home Route
    Route::get('/', function () {
        return view('home');
    })->name('home');

    // Mutasi Routes
    Route::get('/mutasi', function () {
        return view('pages.mutasi.index');
    })->name('mutasi.index');

    // SMM Routes
    Route::get('/smm', function () {
        return view('pages.smm.index');
    })->name('smm.index');

    // MOU Routes
    Route::get('/mou', function () {
        return view('pages.mou.index');
    })->name('mou.index');

    // Duka Routes (CRUD)
    Route::delete('/duka/bulk-delete', [DukaController::class, 'bulkDelete'])->name('duka.bulkDelete');

    Route::resource('duka', controller: DukaController::class)->except(['show']);
    Route::post('/duka/import', [DukaController::class, 'import'])->name('duka.import');
    Route::get('/duka/export', [DukaController::class, 'export'])->name('duka.export');

Route::delete('/suratkeluar/bulk-delete', [SuratKeluarController::class, 'bulkDelete'])->name('suratkeluar.bulkDelete');

Route::resource('suratkeluar', controller: SuratKeluarController::class)->except(['show']);
Route::post('/suratkeluar/import', [SuratKeluarController::class, 'import'])->name('suratkeluar.import');
Route::get('/suratkeluar/export', [SuratKeluarController::class, 'export'])->name('suratkeluar.export');


    Route::delete('/suratmasuk/bulk-delete', [SuratMasukController::class, 'bulkDelete'])->name('suratmasuk.bulkDelete');

    Route::resource('suratmasuk', controller: SuratMasukController::class)->except('show');
    Route::post('/suratmasuk/import', [SuratMasukController::class, 'import'])->name('suratmasuk.import');
    Route::get('/suratmasuk/export', action: [SuratMasukController::class, 'export'])->name('suratmasuk.export');

    Route::delete('/driverdireksi/bulk-delete', [DriverDireksiController::class, 'bulkDelete'])->name('driverdireksi.bulkDelete');

    Route::resource('driverdireksi', DriverDireksiController::class)->except(['show']);;
    Route::post('/driverdireksi/import', [DriverDireksiController::class, 'import'])->name('driverdireksi.import');
    Route::get('/driverdireksi/export', [DriverDireksiController::class, 'export'])->name('driverdireksi.export');

    Route::delete('/payment/bulk-delete', [PaymentController::class, 'bulkDelete'])->name('payment.bulkDelete');
    
Route::resource('payment', PaymentController::class)->except(['show']);
Route::post('/payment/import', [PaymentController::class, 'import'])->name('payment.import');   
Route::get('/payment/export', [PaymentController::class, 'export'])->name('payment.export');

Route::delete('/mutasi/bulk-delete', [MutasiController::class, 'bulkDelete'])->name('mutasi.bulkDelete');

Route::resource('mutasi', MutasiController::class)->except(['show']);
Route::post('/mutasi/import', [MutasiController::class, 'import'])->name('mutasi.import');
Route::get('/mutasi/export', [MutasiController::class, 'export'])->name('mutasi.export');

Route::delete('/mou/bulk-delete', [MouController::class, 'bulkDelete'])->name('mou.bulkDelete');

Route::resource('mou', MouController::class)->except(['show']);
Route::post('/mou/import', [MouController::class, 'import'])->name('mou.import');
Route::get('/mou/export', [MouController::class, 'export'])->name('mou.export');


    // Change Password Routes (Permanent System)
    Route::get('/change-password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [ChangePasswordController::class, 'changePassword'])->name('change-password.update');
    Route::post('/change-password/reset', [ChangePasswordController::class, 'resetToDefault'])->name('change-password.reset');
    Route::post('/change-password/reset-user', [ChangePasswordController::class, 'resetUserPassword'])->name('change-password.reset-user');

    // Admin Password Management Routes
    Route::get('/admin/passwords', [ChangePasswordController::class, 'viewAllPasswords'])->name('admin.passwords');

    // Debug Route (Development only)
    Route::get('/debug/accounts', [OTPController::class, 'showCurrentAccounts'])->name('debug.accounts');

    // Dynamic Page Route (MUST BE LAST)
    Route::get('/page/{page}', function ($page) {
        // Safety check
        if ($page === 'home') {
            return redirect()->route('home');
        }
        return view(view: "pages.$page.index");
    });
});

// FAQ Route
Route::get('/faq', function () {
    return view('pages.faq.index');
})->name('faq');

Route::post('/faq/kirim', [FaqController::class, 'submitQuestion'])->name('faq.submit');

Route::get('/panduan', function () {
    return view('pages.panduan.index');
})->name('panduan');


// Route untuk check authentication status
Route::get('/check-auth', function (Request $request) {
    if (Auth::check()) {
        // Update last activity di session
        Session::put('last_activity', time());

        return response()->json([
            'authenticated' => true,
            'user_id' => Auth::id(),
            'timestamp' => time()
        ]);
    } else {
        return response()->json([
            'authenticated' => false,
            'message' => 'User tidak terautentikasi'
        ], 401);
    }
})->middleware('web');

// Route logout yang sudah diperbaiki
Route::post('/logout', function (Request $request) {
    $isAutoLogout = $request->input('auto_logout', false) === '1';
    $tabId = $request->input('tab_id', 'unknown');

    // Log aktivitas logout
    Log::info($isAutoLogout ? 'Auto logout triggered' : 'Manual logout triggered', [
        'user_id' => Auth::id(),
        'tab_id' => $tabId,
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'timestamp' => now(),
        'session_id' => Session::getId()
    ]);

    // Logout user
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Response untuk auto logout atau AJAX request
    if ($isAutoLogout || $request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => $isAutoLogout ? 'Auto logout berhasil' : 'Logout berhasil',
            'redirect' => '/login'
        ]);
    }

    // Redirect untuk manual logout dari form
    return redirect('/login')->with('success', 'Anda telah berhasil logout');
})->name('logout');

// Route untuk debugging (hanya untuk development)
Route::get('/debug/session', function (Request $request) {
    // Hanya bisa diakses di environment local
    if (!app()->environment('local')) {
        abort(404);
    }

    return response()->json([
        'environment' => app()->environment(),
        'auth_check' => Auth::check(),
        'user_id' => Auth::id(),
        'session_id' => Session::getId(),
        'last_activity' => Session::get('last_activity'),
        'session_lifetime' => config('session.lifetime'),
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent()
    ]);
})->middleware('web');
