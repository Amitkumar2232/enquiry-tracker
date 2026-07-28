<?php

use App\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EnquiryController::class, 'page']);

Route::prefix('api')->group(function () {
    Route::get('/enquiries/export', [EnquiryController::class, 'export']);
    Route::get('/enquiries', [EnquiryController::class, 'index']);
    Route::post('/enquiries', [EnquiryController::class, 'store']);
    Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update']);
    Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy']);
});
