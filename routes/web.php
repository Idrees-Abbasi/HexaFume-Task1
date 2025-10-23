<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReferralController;


Route::get('/', function () {
    return view('welcome');
});



Route::post('/import-csv', [ReferralController::class, 'uploadCsv'])->name('referrals.import');
Route::get('/referrals', [ReferralController::class, 'list'])->name('referrals.list');
Route::get('/preview-emails', [ReferralController::class, 'preview'])->name('referrals.preview');
Route::post('/send-emails', [ReferralController::class, 'sendEmails'])->name('referrals.send');
