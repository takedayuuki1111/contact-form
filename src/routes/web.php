<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

Route::get('/', [ContactController::class, 'index'])->name('contact.index');
Route::get('/logaut', function () {
    return view('contact.logout'); 
})->name('top');
Route::post('/contact/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');
Route::post('/contact/thanks', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact/thanks', function () {
    return view('contact.thanks'); 
})->name('contact.thanks');

Route::middleware('auth')->group(function () {
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');
Route::get('/admin/{id}/delete', [AdminController::class, 'showDeleteForm'])->name('admin.delete');
Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
});