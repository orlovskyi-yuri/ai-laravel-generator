<?php

use App\Services\GroqService;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AiController::class, 'index']);
Route::post('/generate', [AiController::class, 'generate'])->name('generate');

//Route::get('/test-groq', function (GroqService $groq) {
//    $output = $groq->generateDescription('Write a product description for a red t-shirt.');
//    return "<pre>$output</pre>";
//});