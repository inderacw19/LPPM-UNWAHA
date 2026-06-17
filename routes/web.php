<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DosenController;


// Frontend Controllers
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\SubmissionController;



/*
|--------------------------------------------------------------------------
| FRONTEND (WEBSITE)
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('pengajuan/hibah-internal')
    ->name('hibah.')
    ->group(function () {

        Route::get('/', [SubmissionController::class, 'create'])->name('index');
        Route::post('/store', [SubmissionController::class, 'store'])->name('store');
        Route::get('/tracking', [SubmissionController::class, 'tracking'])->name('tracking');

    });



/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
