<?php

use Illuminate\Support\Facades\Route;

// routes/web.php
use App\Http\Controllers\VcardController;
use App\Http\Controllers\Admin\VcardAdminController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/v/{slug}', [VcardController::class, 'show'])->name('vcard.show');
Route::get('/v/{slug}.vcf', [VcardController::class, 'download'])->name('vcard.download');

Route::prefix('admin')->name('admin.')->group(function () {
    // kalau sudah ada auth, aktifkan middleware berikut:
    // ->middleware(['auth'])

    Route::get('vcards',            [VcardAdminController::class, 'index'])->name('vcards.index');
    Route::get('vcards/create',     [VcardAdminController::class, 'create'])->name('vcards.create');
    Route::post('vcards',           [VcardAdminController::class, 'store'])->name('vcards.store');
    Route::get('vcards/{vcard}/edit',[VcardAdminController::class, 'edit'])->name('vcards.edit');
    Route::put('vcards/{vcard}',    [VcardAdminController::class, 'update'])->name('vcards.update');
    Route::delete('vcards/{vcard}', [VcardAdminController::class, 'destroy'])->name('vcards.destroy');
});
