<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية (متاحة للجميع)
Route::get('/', function () {
    return view('home');
})->name('home');

// ==========================================
// مصادقة الدخول والتسجيل (مع شرط موافقة المدير)
// ==========================================
$loginPath = config('app.admin_login_path', 'sys-access-auth-8492');

Route::get($loginPath, [AuthController::class, 'showLoginForm'])->name('login');
Route::post($loginPath, [AuthController::class, 'login'])->name('login.post');
Route::get($loginPath . '/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post($loginPath . '/register', [AuthController::class, 'register'])->name('register.post');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// تحويل اللوحة الموحّدة والمسارات القديمة إلى لوحة Filament (/admin)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('filament.admin.pages.dashboard'))->name('dashboard');
    Route::get('/portal', fn () => redirect()->route('filament.admin.pages.dashboard'))->name('portal.dashboard');
});

// ==========================================
// الطباعة والتصدير الرسمي المطابق للأصل (A4)
// ==========================================
Route::middleware(['auth', 'permission:exports.print'])->group(function () {
    Route::get('sessions/{session}/print-attendance', [ExportController::class, 'printAttendance'])->name('sessions.print.attendance');
    Route::get('sessions/{session}/print-report', [ExportController::class, 'printReport'])->name('sessions.print.report');
});
