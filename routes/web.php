<?php
// === FILE: routes/web.php ===
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LaporanAdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserManageController;
use Illuminate\Support\Facades\Route;

// --- Redirect root ---
Route::get('/', fn() => redirect('/login'));

// --- Auth ---
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// --- Protected ---
Route::middleware('auth')->group(function () {

    // Dashboard (role-based)
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? app(AdminController::class)->dashboard()
            : app(SiswaController::class)->dashboard();
    })->name('dashboard');

    // --- ADMIN ---
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/jadwal',          [JadwalController::class, 'index'])->name('admin.jadwal');
        Route::post('/jadwal',         [JadwalController::class, 'store']);
        Route::delete('/jadwal/{id}',  [JadwalController::class, 'destroy'])->name('admin.jadwal.delete');

        Route::get('/laporan',         [LaporanAdminController::class, 'index'])->name('admin.laporan');
        Route::get('/laporan/{id}',    [LaporanAdminController::class, 'show'])->name('admin.laporan.show');

        Route::get('/siswa',           [UserManageController::class, 'index'])->name('admin.users');
        Route::post('/siswa',          [UserManageController::class, 'store']);
        Route::delete('/siswa/{id}',   [UserManageController::class, 'destroy'])->name('admin.users.delete');
    });

    // --- SISWA ---
    Route::get('/piket',    [SiswaController::class, 'piketForm'])->name('siswa.piket');
    Route::post('/piket',   [SiswaController::class, 'submitPiket'])->name('siswa.piket.submit');
    Route::get('/riwayat',  [SiswaController::class, 'riwayat'])->name('siswa.riwayat');
});