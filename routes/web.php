<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DataEntryController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'permission:manage-all'])->get('/admin', function () {
    return "Welcome to the admin panel.";
});

Route::middleware(['auth', 'permission:entry-data'])->get('/data-entry', function () {
    return "Welcome to the data entry page.";
});
Route::middleware(['auth', 'permission:view-data'])->get('/data-view', function () {
    return "Welcome to the data viewing page.";
});




Route::middleware(['auth','permission:entry-data'])->group(function() {
    Route::get('/entry', [DataEntryController::class, 'index'])->name('data.entry.index'); // DataTables
    Route::get('/entry/create', [DataEntryController::class, 'create'])->name('data.entry.create'); // Form
    Route::post('/entry', [DataEntryController::class, 'store'])->name('data.entry.store'); // Submit
    Route::delete('/entry/{id}', [DataEntryController::class, 'destroy'])->name('data.entry.destroy'); // Delete
    Route::get('/entry/{id}/edit', [DataEntryController::class, 'edit'])->name('data.entry.edit'); // Edit Form
    Route::put('/entry/{id}', [DataEntryController::class, 'update'])->name('data.entry.update'); // Update Submit
});



Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index'); // daftar user
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create'); // form tambah user
    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store'); // simpan user baru
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit'); // form edit user
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update'); // update user
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy'); // hapus user
});

Route::middleware(['auth', 'permission:view-data'])->group(function () {
    Route::get('/view', [App\Http\Controllers\DataViewController::class, 'index'])->name('data.view.index');
});
