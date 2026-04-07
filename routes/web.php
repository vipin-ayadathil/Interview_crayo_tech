<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FormController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\ExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'ensure.admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('admin.dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::delete('/users/{user}', [UserController::class, 'delete'])->name('admin.users.delete');

    Route::get('/forms', [FormController::class, 'index'])->name('admin.forms.index');
    Route::get('/forms/create', [FormController::class, 'create'])->name('admin.forms.create');
    Route::post('/forms', [FormController::class, 'store'])->name('admin.forms.store');
    Route::get('/forms/{form}/edit', [FormController::class, 'edit'])->name('admin.forms.edit');
    Route::patch('/forms/{form}', [FormController::class, 'update'])->name('admin.forms.update');
    Route::delete('/forms/{form}', [FormController::class, 'delete'])->name('admin.forms.delete');
    Route::post('/forms/{form}/fields', [FormController::class, 'addField'])->name('admin.forms.addField');

    Route::get('/submissions', [SubmissionController::class, 'index'])->name('admin.submissions.index');
    Route::delete('/submissions/{submission}', [SubmissionController::class, 'delete'])->name('admin.submissions.delete');

    Route::get('/import', [ImportController::class, 'index'])->name('admin.import.index');
    Route::post('/import/preview', [ImportController::class, 'preview'])->name('admin.import.preview');
    Route::post('/import', [ImportController::class, 'store'])->name('admin.import.store');

    Route::get('/export', [ExportController::class, 'index'])->name('admin.export.index');
    Route::post('/export/download', [ExportController::class, 'download'])->name('admin.export.download');
});

require __DIR__.'/auth.php';
