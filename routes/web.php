<?php

use App\Http\Controllers\EmailController;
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
    return redirect()->route('mails.index');
});

Route::get('/mails', [EmailController::class, 'index'])->name('mails.index');
Route::get('/mails/create', [EmailController::class, 'create'])->name('mails.create');
Route::post('/mails', [EmailController::class, 'store'])->name('mails.store');
