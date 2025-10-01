<?php

use App\Http\Controllers\TrainingCategoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::resource('training_categories', TrainingCategoryController::class)
    ->name('index', 'training_categories_index')
    ->name('show', 'training_categories_show')
    ->middleware(['auth', 'verified']);

Route::get('train-detail', function () {
    return Inertia::render('TrainDetail');
})->middleware(['auth', 'verified'])->name('train-detail');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
