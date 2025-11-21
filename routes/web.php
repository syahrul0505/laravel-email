<?php

use App\Http\Controllers\EmailController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login'); // redirect ke login
});

Route::middleware(['auth'])->group(function () {
    // user
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users-get-data', [UserController::class, 'getData'])->name('users.get-data');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/mails', [EmailController::class, 'index'])->name('mails.index');
    Route::get('/mails-get-data', [EmailController::class, 'getData'])->name('mails.get-data');
    Route::get('/mails/create', [EmailController::class, 'create'])->name('mails.create');
    Route::post('/mails', [EmailController::class, 'store'])->name('mails.store');
});

