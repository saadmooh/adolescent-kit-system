<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataPortalController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية (متاحة للجميع)
Route::get('/', function () {
    return view('home');
})->name('home');

// ==========================================
// استبيان جمع البيانات — ولاية أدرار
// ==========================================
$surveyResultsPath = trim((string) config('adrar_survey.results_path', 'r-906c2a930d113f0e1a8677e8cd833c91'), '/');

Route::get('/survey', [SurveyController::class, 'index'])->name('survey.index');
Route::post('/survey', [SurveyController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('survey.store');

// رابط سري معقد لعرض النتائج وتصديرها دون تسجيل دخول
Route::get("/survey/{$surveyResultsPath}", [SurveyController::class, 'results'])->name('survey.results');
Route::get("/survey/{$surveyResultsPath}/export", [SurveyController::class, 'exportCsv'])->name('survey.export');
Route::get("/survey/{$surveyResultsPath}/submissions/{response}", [SurveyController::class, 'show'])->name('survey.show');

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
// بوابة عرض البيانات المباشرة (للمسيّر والمدير دون الدخول للوحة التحكم)
// ==========================================
Route::middleware(['auth', 'permission:data.view'])->group(function () {
    Route::get('/data', [DataPortalController::class, 'index'])->name('data.index');
    Route::get('/data/sessions/{session}', [DataPortalController::class, 'show'])->name('data.sessions.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('filament.admin.pages.dashboard'))->name('dashboard');
    Route::get('/portal', fn () => auth()->user()?->hasPermission('data.view')
        ? redirect()->route('data.index')
        : redirect()->route('filament.admin.pages.dashboard')
    )->name('portal.dashboard');
});

// ==========================================
// الطباعة والتصدير الرسمي المطابق للأصل (A4)
// ==========================================
Route::middleware(['auth', 'permission:exports.print'])->group(function () {
    Route::get('sessions/{session}/print-attendance', [ExportController::class, 'printAttendance'])->name('sessions.print.attendance');
    Route::get('sessions/{session}/print-report', [ExportController::class, 'printReport'])->name('sessions.print.report');
});
