<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\WriterController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/article/index', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/show/{article}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/article/category/{category}', [ArticleController::class, 'byCategory'])->name('article.byCategory');
Route::get('/search', [PublicController::class, 'search'])->name('article.search');

// PAGINA 34 - LAVORA CON NOI
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::post('/careers/submit', [PublicController::class, 'careersSubmit'])->name('careers.submit');

// PAGINA 44 - GRUPPO ADMIN
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // PAGINA 47 - ATTIVA RUOLI
    Route::patch('/admin/set-admin/{user}', [AdminController::class, 'setAdmin'])->name('admin.setAdmin');
    Route::patch('/admin/set-revisor/{user}', [AdminController::class, 'setRevisor'])->name('admin.setRevisor');
    Route::patch('/admin/set-writer/{user}', [AdminController::class, 'setWriter'])->name('admin.setWriter');

    // PAGINA 51 - GESTIONE TAG E CATEGORIE
    Route::get('/admin/edit/tag/{tag}', [AdminController::class, 'editTag'])->name('admin.editTag');
    Route::put('/admin/update/tag/{tag}', [AdminController::class, 'updateTag'])->name('admin.updateTag');
    Route::delete('/admin/delete/tag/{tag}', [AdminController::class, 'deleteTag'])->name('admin.deleteTag');

    Route::get('/admin/edit/category/{category}', [AdminController::class, 'editCategory'])->name('admin.editCategory');
    Route::put('/admin/update/category/{category}', [AdminController::class, 'updateCategory'])->name('admin.updateCategory');
    Route::delete('/admin/delete/category/{category}', [AdminController::class, 'deleteCategory'])->name('admin.deleteCategory');
});

// PAGINA 52 - GRUPPO REVISOR
Route::middleware(['auth', 'revisor'])->group(function () {
    Route::get('/revisor/dashboard', [RevisorController::class, 'dashboard'])->name('revisor.dashboard');
    Route::patch('/revisor/accept/{article}', [RevisorController::class, 'acceptArticle'])->name('revisor.acceptArticle');
    Route::patch('/revisor/reject/{article}', [RevisorController::class, 'rejectArticle'])->name('revisor.rejectArticle');
    Route::patch('/revisor/undo/{article}', [RevisorController::class, 'undoArticle'])->name('revisor.undoArticle');
});

// PAGINA 50 - GRUPPO WRITER
Route::middleware(['auth', 'writer'])->group(function () {
    Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
    Route::post('/article/store', [ArticleController::class, 'store'])->name('article.store');

    // USER STORY 6 - DASHBOARD REDATTORE
    Route::get('/writer/dashboard', [WriterController::class, 'dashboard'])->name('writer.dashboard');
    Route::get('/writer/edit/{article}', [WriterController::class, 'edit'])->name('writer.edit');
    Route::put('/writer/update/{article}', [WriterController::class, 'update'])->name('writer.update');
    Route::delete('/writer/delete/{article}', [WriterController::class, 'destroy'])->name('writer.destroy');
});