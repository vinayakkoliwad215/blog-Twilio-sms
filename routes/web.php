<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsTwilioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('sms/send', [SmsTwilioController::class, 'sendSms']);