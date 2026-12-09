<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'employeeCount' => \App\Models\User::where('is_active', true)->count(),
        'announcementCount' => \App\Models\Announcement::count(),
        'documentCount' => \App\Models\Document::count(),
        'latestAnnouncements' => \App\Models\Announcement::with('author')->latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('directory', [DirectoryController::class, 'index'])->name('directory.index');
    Route::get('directory/{user}', [DirectoryController::class, 'show'])->name('directory.show');
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
