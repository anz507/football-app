<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('train', function () {
    return Inertia::render('Train');
})->middleware(['auth', 'verified'])->name('train');

Route::get('train-detail', function () {
    return Inertia::render('TrainDetail');
})->middleware(['auth', 'verified'])->name('train-detail');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
