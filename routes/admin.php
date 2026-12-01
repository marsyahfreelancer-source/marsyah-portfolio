<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('admin.login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');

        Route::get('forgot-password', [PasswordResetController::class, 'showForgot'])->name('admin.password.request');
        Route::post('forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('admin.password.email');

        // Nama "password.reset" wajib persis ini: dipakai link di email bawaan Laravel.
        Route::get('reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
        Route::post('reset-password', [PasswordResetController::class, 'reset'])->name('admin.password.update');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('profile', [ProfileController::class, 'edit'])->name('admin.profile');
        Route::put('profile', [ProfileController::class, 'update'])->name('admin.profile.update');

        Route::get('projects', [ProjectController::class, 'index'])->name('admin.projects');
        Route::get('projects/create', [ProjectController::class, 'create'])->name('admin.projects.create');
        Route::post('projects', [ProjectController::class, 'store'])->name('admin.projects.store');
        Route::get('projects/{id}/edit', [ProjectController::class, 'edit'])->name('admin.projects.edit');
        Route::put('projects/{id}', [ProjectController::class, 'update'])->name('admin.projects.update');
        Route::delete('projects/{id}', [ProjectController::class, 'destroy'])->name('admin.projects.destroy');
        Route::post('project-categories', [ProjectController::class, 'storeCategory'])->name('admin.project-categories.store');
        Route::delete('project-categories/{id}', [ProjectController::class, 'destroyCategory'])->name('admin.project-categories.destroy');

        Route::get('skills', [SkillController::class, 'index'])->name('admin.skills');
        Route::post('skills', [SkillController::class, 'store'])->name('admin.skills.store');
        Route::put('skills/{id}', [SkillController::class, 'update'])->name('admin.skills.update');
        Route::delete('skills/{id}', [SkillController::class, 'destroy'])->name('admin.skills.destroy');
        Route::post('skill-categories', [SkillController::class, 'storeCategory'])->name('admin.skill-categories.store');
        Route::put('skill-categories/{id}', [SkillController::class, 'updateCategory'])->name('admin.skill-categories.update');
        Route::delete('skill-categories/{id}', [SkillController::class, 'destroyCategory'])->name('admin.skill-categories.destroy');

        Route::get('certificates', [CertificateController::class, 'index'])->name('admin.certificates');
        Route::get('certificates/{id}/edit', [CertificateController::class, 'edit'])->name('admin.certificates.edit');
        Route::post('certificates', [CertificateController::class, 'store'])->name('admin.certificates.store');
        Route::put('certificates/{id}', [CertificateController::class, 'update'])->name('admin.certificates.update');
        Route::delete('certificates/{id}', [CertificateController::class, 'destroy'])->name('admin.certificates.destroy');
        Route::post('certificate-categories', [CertificateController::class, 'storeCategory'])->name('admin.certificate-categories.store');
        Route::put('certificate-categories/{id}', [CertificateController::class, 'updateCategory'])->name('admin.certificate-categories.update');
        Route::delete('certificate-categories/{id}', [CertificateController::class, 'destroyCategory'])->name('admin.certificate-categories.destroy');

        Route::get('settings', [SettingsController::class, 'edit'])->name('admin.settings');
        Route::put('settings/account', [SettingsController::class, 'updateAccount'])->name('admin.settings.account');
        Route::put('settings/password', [SettingsController::class, 'updatePassword'])->name('admin.settings.password');
    });
});
