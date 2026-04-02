<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\JobApplicationController;

Route::get('/job-app', [JobApplicationController::class, 'create'])->name('job-app.create');
Route::post('/job-app', [JobApplicationController::class, 'store'])->name('job-app.store');
Route::get('/job-apps', [JobApplicationController::class, 'index'])->name('job-app.index');
Route::get('/job-app/{id}/edit', [JobApplicationController::class, 'edit'])->name('job-app.edit');
Route::put('/job-app/{id}', [JobApplicationController::class, 'update'])->name('job-app.update');
Route::delete('/job-app/{id}', [JobApplicationController::class, 'destroy'])->name('job-app.destroy');