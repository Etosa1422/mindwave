<?php

use App\Http\Controllers\SendEmailController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home.home');
});

Route::get('/send-mail', function () {
    return view('home.send_mail');
});


Route::get('/sent-emails', [SendEmailController::class, 'sentEmails'])->name('sent-emails');
Route::delete('/sent-emails/{sentEmail}', [SendEmailController::class, 'deleteSentEmail'])->name('sent-emails.destroy');
Route::delete('/sent-emails', [SendEmailController::class, 'clearSentEmails'])->name('sent-emails.clear');
Route::get('/send-email', [SendEmailController::class, 'index'])->name('send.email');
Route::post('/send-email', [SendEmailController::class, 'send'])->name('send.email.post');


