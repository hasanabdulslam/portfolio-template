<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LanguageItemController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\UiLabelController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\TerminalLineController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

// Public site
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// صفحة تفاصيل مشروع واحد
Route::get('/projects/{project}', [HomeController::class, 'showProject'])->name('projects.show');

// Language switching
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Auth
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Admin area (protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('projects', ProjectController::class)->except('show');
    Route::resource('activities', ActivityController::class)->except('show');
    Route::resource('experiences', ExperienceController::class)->except('show');
    Route::resource('skills', SkillController::class)->except('show');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::resource('languages', LanguageItemController::class)->except('show');
    Route::resource('education', EducationController::class)->except('show');
    Route::resource('certifications', CertificationController::class)->except('show');
    Route::resource('achievements', AchievementController::class)->except('show');

    Route::get('sections', [SectionController::class, 'index'])->name('sections.index');
    Route::put('sections', [SectionController::class, 'update'])->name('sections.update');
    Route::get('ui-labels', [UiLabelController::class, 'index'])->name('ui_labels.index');
    Route::put('ui-labels', [UiLabelController::class, 'update'])->name('ui_labels.update');
    Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('account', [AccountController::class, 'update'])->name('account.update');
    Route::put('account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::resource('terminal', TerminalLineController::class)->except('show')->parameters(['terminal' => 'terminal']);

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
});