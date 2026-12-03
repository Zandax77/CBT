<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\QuestionImportController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeExportController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\ExamMonitoringController;
use App\Http\Controllers\PasswordController;

Route::get('/', fn () => redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/daftar-guru', [AuthController::class, 'showTeacherRegister'])->name('register.teacher');
    Route::post('/daftar-guru', [AuthController::class, 'registerTeacher'])->name('register.teacher.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/ubah-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::post('/ubah-password', [PasswordController::class, 'update'])->name('password.update');
    Route::get('/template-soal.xlsx', [QuestionImportController::class, 'template'])->middleware('role:admin,guru')->name('questions.template');

    Route::middleware('role:admin,guru')->group(function () {
        Route::view('/petunjuk-guru', 'guides.teacher')->name('teacher.guide');
        Route::post('/exams/bulk-destroy', [ExamController::class, 'bulkDestroy'])->name('exams.bulk_destroy');
        Route::get('/exams/{exam}/peserta', [ExamController::class, 'participants'])->name('exams.participants');
        Route::get('/exams/{exam}/peserta/cetak-kartu', [ExamController::class, 'printParticipantCards'])->name('exams.participants.print_cards');
        Route::post('/exams/{exam}/peserta/{student}/reset-password', [ExamController::class, 'resetParticipantPassword'])->name('exams.participants.reset_password');
        Route::resource('exams', ExamController::class)->except(['show']);
        Route::get('/exams/{exam}/import', [QuestionImportController::class, 'form'])->name('questions.import.form');
        Route::post('/exams/{exam}/import', [QuestionImportController::class, 'import'])->name('questions.import');
        Route::post('/exams/{exam}/rotate-token', [ExamController::class, 'rotateToken'])->name('exams.rotate_token');

        // Kelola soal manual (dengan gambar)
        Route::get('/exams/{exam}/soal', [QuestionController::class, 'index'])->name('questions.list');
        Route::post('/exams/{exam}/soal/shuffle', [QuestionController::class, 'shuffleByType'])->name('questions.shuffle');
        Route::get('/exams/{exam}/soal/tambah', [QuestionController::class, 'create'])->name('questions.create');
        Route::post('/exams/{exam}/soal', [QuestionController::class, 'store'])->name('questions.store');
        Route::get('/exams/{exam}/soal/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/exams/{exam}/soal/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/exams/{exam}/soal/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    });

    Route::middleware('role:siswa')->group(function () {
        Route::get('/ujian', [AttemptController::class, 'index'])->name('attempts.index');
        Route::post('/ujian/{exam}/mulai', [AttemptController::class, 'start'])->name('attempts.start');
        Route::get('/pengerjaan/{attempt}', [AttemptController::class, 'show'])->name('attempts.show');
        Route::post('/pengerjaan/{attempt}/jawaban', [AttemptController::class, 'save'])->name('attempts.save');
        Route::post('/pengerjaan/{attempt}/selesai', [AttemptController::class, 'submit'])->name('attempts.submit');
        Route::post('/pengerjaan/{attempt}/pelanggaran', [AttemptController::class, 'reportViolation'])->name('attempts.violation');
        Route::get('/hasil', [ResultController::class, 'student'])->name('results.student');
    });

    // Monitoring (Admin & Kepala Sekolah)
    Route::middleware('role:admin,kepala_sekolah')->group(function () {
        Route::get('/monitoring', [ExamMonitoringController::class, 'index'])->name('monitoring.index');
    });

    // Hasil & Rekap Nilai Ujian (Admin, Kepala Sekolah & Guru)
    Route::middleware('role:admin,kepala_sekolah,guru')->group(function () {
        Route::get('/admin/hasil', [ResultController::class, 'admin'])->name('results.admin');
        Route::get('/admin/rekap-nilai', [GradeExportController::class, 'index'])->name('admin.grades.index');
        Route::get('/admin/rekap-nilai/export', [GradeExportController::class, 'export'])->name('admin.grades.export');
    });

    // Rilis Nilai Ujian (Admin & Guru pemilik ujian)
    Route::middleware('role:admin,guru')->group(function () {
        Route::post('/admin/hasil/rilis-masal', [ResultController::class, 'bulkRelease'])->name('results.bulk_release');
        Route::post('/admin/hasil/{attempt}/rilis', [ResultController::class, 'release'])->name('results.release');
    });

    Route::middleware('role:admin')->group(function () {
        // Pengelolaan siswa (hanya admin)
        Route::post('/admin/siswa-bulk-destroy', [StudentController::class, 'bulkDestroy'])->name('admin.students.bulk_destroy');
        Route::resource('admin/siswa', StudentController::class)
            ->except(['show'])
            ->names('admin.students');

        Route::get('/admin/siswa-template.xlsx', [StudentController::class, 'template'])
            ->name('admin.students.template');

        Route::post('/admin/siswa-import', [StudentController::class, 'import'])
            ->name('admin.students.import');

        Route::get('/admin/siswa/{siswa}/cetak-kartu', [StudentController::class, 'printCard'])
            ->name('admin.students.print_card');

        Route::get('/admin/cetak-kartu-massal', [StudentController::class, 'printCards'])
            ->name('admin.students.print_cards');

        // Pengelolaan guru (hanya admin)
        Route::post('/admin/guru-bulk-destroy', [TeacherController::class, 'bulkDestroy'])->name('admin.teachers.bulk_destroy');
        Route::post('/admin/guru-aktivasi-massal', [TeacherController::class, 'bulkActivate'])->name('admin.teachers.bulk_activate');
        Route::post('/admin/guru/{guru}/aktivasi', [TeacherController::class, 'activate'])->name('admin.teachers.activate');
        Route::post('/admin/guru/{guru}/nonaktifkan', [TeacherController::class, 'deactivate'])->name('admin.teachers.deactivate');
        Route::get('/admin/guru-template.xlsx', [TeacherController::class, 'template'])
            ->name('admin.teachers.template');

        Route::post('/admin/guru-import', [TeacherController::class, 'import'])
            ->name('admin.teachers.import');

        Route::resource('admin/guru', TeacherController::class, ['parameters' => ['guru' => 'guru']])
            ->except(['show'])
            ->names('admin.teachers');

        // Pengaturan Sekolah (hanya admin)
        Route::get('/admin/pengaturan-sekolah', [SchoolSettingController::class, 'edit'])
            ->name('admin.school-settings.edit');
        Route::post('/admin/pengaturan-sekolah', [SchoolSettingController::class, 'update'])
            ->name('admin.school-settings.update');

        // Reset Password Akun User (hanya admin)
        Route::get('/admin/reset-password', [PasswordController::class, 'adminIndex'])
            ->name('admin.users.password.index');
        Route::post('/admin/reset-password-massal', [PasswordController::class, 'adminBulkReset'])
            ->name('admin.users.password.bulk_reset');
        Route::post('/admin/reset-password/{user}', [PasswordController::class, 'adminReset'])
            ->name('admin.users.password.reset');
    });
});

// Helper setup deployment untuk cPanel / hPanel Hostinger
// Berguna jika hosting tidak memiliki akses terminal SSH
Route::get('/hpanel-setup', function (\Illuminate\Http\Request $request) {
    $secret = env('DEPLOY_SECRET', env('APP_KEY'));
    $providedKey = $request->query('key');

    if (empty($secret) || empty($providedKey) || !hash_equals($secret, $providedKey)) {
        abort(403, 'Akses tidak diizinkan. Kunci rahasia (key) tidak valid atau belum diatur.');
    }

    $action = $request->query('action', 'all');
    $results = [];

    // 1. Buat symbolic link storage (bersihkan broken symlink / folder kosong bawaan ZIP)
    if ($action === 'all' || $action === 'storage') {
        try {
            $publicStorageDir = storage_path('app/public');
            if (!is_dir($publicStorageDir)) {
                @mkdir($publicStorageDir, 0755, true);
            }
            if (!is_dir($publicStorageDir . '/school')) {
                @mkdir($publicStorageDir . '/school', 0755, true);
            }

            $linkPath = public_path('storage');
            if (is_link($linkPath) && !file_exists($linkPath)) {
                @unlink($linkPath);
            } elseif (is_dir($linkPath) && !is_link($linkPath)) {
                $items = @scandir($linkPath);
                if ($items !== false && count($items) <= 2) {
                    @rmdir($linkPath);
                }
            }

            \Illuminate\Support\Facades\Artisan::call('storage:link');
            $results['storage:link'] = trim(\Illuminate\Support\Facades\Artisan::output()) ?: 'Storage link berhasil dibuat.';
        } catch (\Throwable $e) {
            $results['storage:link'] = 'Fallback route aktif (symlink dilewati): ' . $e->getMessage();
        }
    }

    // 2. Jalankan migrasi database
    if ($action === 'all' || $action === 'migrate') {
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $results['migrate'] = trim(\Illuminate\Support\Facades\Artisan::output()) ?: 'Migrasi database berhasil dijalankan.';
        } catch (\Throwable $e) {
            $results['migrate'] = 'Error: ' . $e->getMessage();
        }
    }

    // 3. Cache konfigurasi & optimasi performa
    if ($action === 'all' || $action === 'optimize') {
        try {
            \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            \Illuminate\Support\Facades\Artisan::call('config:cache');
            \Illuminate\Support\Facades\Artisan::call('route:cache');
            \Illuminate\Support\Facades\Artisan::call('view:cache');
            $results['optimize'] = 'Optimasi config, route, dan view cache berhasil diterapkan.';
        } catch (\Throwable $e) {
            $results['optimize'] = 'Error: ' . $e->getMessage();
        }
    }

    return response()->json([
        'status'  => 'success',
        'message' => 'Setup deployment Hostinger berhasil dijalankan.',
        'details' => $results,
    ]);
});

// Penyajian file media publik (logo sekolah, gambar soal) tanpa bergantung pada symlink
Route::get('/media/{path}', [SchoolSettingController::class, 'serveMedia'])
    ->where('path', '.*')
    ->name('media.serve');

// Fallback /storage/{path} untuk shared hosting / hPanel apabila symlink public/storage gagal atau diblokir
Route::get('/storage/{path}', [SchoolSettingController::class, 'serveMedia'])
    ->where('path', '.*')
    ->name('storage.serve');
