<?php

use App\Http\Controllers\GiveawayController;
use Illuminate\Support\Facades\Route;

Route::middleware('superAdmin')->group(function () {
    Route::get('/giveaways', [GiveawayController::class, 'index'])->name('giveaway.index');
    Route::post('/giveaways', [GiveawayController::class, 'draw'])->name('giveaway.draw');
});
