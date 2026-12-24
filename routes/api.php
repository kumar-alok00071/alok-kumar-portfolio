<?php

use App\Http\Controllers\ContactEnquiryController;
use Illuminate\Support\Facades\Route;

Route::post('/enquiries', ContactEnquiryController::class)
    ->middleware('throttle:5,1')
    ->name('api.enquiries.store');
