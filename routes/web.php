<?php

use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\ExtracurricularController;
use App\Http\Controllers\Portal\InquiryController;
use App\Http\Controllers\Portal\PostController;
use App\Http\Controllers\Portal\SchoolProfileController;
use App\Http\Controllers\Portal\TeacherController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Halaman Publik SMP Pelita Sriwijaya
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/guru', [PublicController::class, 'teachers'])->name('public.teachers');
Route::get('/berita', [PublicController::class, 'posts'])->name('public.posts');
Route::get('/berita/{slug}', [PublicController::class, 'showPost'])->name('public.posts.show');
Route::post('/tanya-sekolah', [PublicController::class, 'storeInquiry'])
    ->middleware('throttle:5,1')
    ->name('public.inquiry.store');

// Portal Staf (Dapat diakses Admin Utama & Kontributor)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Berita & Prestasi (Kontributor bisa tulis/edit miliknya; Admin bisa Approve/Publish semua)
    Route::get('/portal/berita', [PostController::class, 'index'])->name('portal.posts.index');
    Route::post('/portal/berita', [PostController::class, 'store'])->name('portal.posts.store');
    Route::put('/portal/berita/{post}', [PostController::class, 'update'])->name('portal.posts.update');
    Route::patch('/portal/berita/{post}/approve', [PostController::class, 'approve'])->name('portal.posts.approve');
    Route::delete('/portal/berita/{post}', [PostController::class, 'destroy'])->name('portal.posts.destroy');

    // Menu Khusus Admin Utama (Staf TU / IT)
    Route::middleware([EnsureUserIsAdmin::class])->group(function () {
        Route::get('/portal/profil', [SchoolProfileController::class, 'edit'])->name('portal.profile.edit');
        Route::put('/portal/profil', [SchoolProfileController::class, 'update'])->name('portal.profile.update');

        Route::get('/portal/guru', [TeacherController::class, 'index'])->name('portal.teachers.index');
        Route::post('/portal/guru', [TeacherController::class, 'store'])->name('portal.teachers.store');
        Route::put('/portal/guru/{teacher}', [TeacherController::class, 'update'])->name('portal.teachers.update');
        Route::delete('/portal/guru/{teacher}', [TeacherController::class, 'destroy'])->name('portal.teachers.destroy');

        Route::get('/portal/ekskul', [ExtracurricularController::class, 'index'])->name('portal.ekskul.index');
        Route::put('/portal/ekskul-settings', [ExtracurricularController::class, 'updateSettings'])->name('portal.ekskul.settings');
        Route::post('/portal/ekskul', [ExtracurricularController::class, 'store'])->name('portal.ekskul.store');
        Route::put('/portal/ekskul/{extracurricular}', [ExtracurricularController::class, 'update'])->name('portal.ekskul.update');
        Route::delete('/portal/ekskul/{extracurricular}', [ExtracurricularController::class, 'destroy'])->name('portal.ekskul.destroy');

        Route::get('/portal/pesan', [InquiryController::class, 'index'])->name('portal.inquiries.index');
        Route::patch('/portal/pesan/{inquiry}/toggle', [InquiryController::class, 'toggleStatus'])->name('portal.inquiries.toggle');
        Route::delete('/portal/pesan/{inquiry}', [InquiryController::class, 'destroy'])->name('portal.inquiries.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';