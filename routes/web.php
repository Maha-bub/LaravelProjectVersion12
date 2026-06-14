<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[FrontendController::class, 'home']);
Route::get('/about',[FrontendController::class, 'about']);
Route::get('/contact',[FrontendController::class, 'contact']);
Route::get('/welcome', [FrontendController::class, 'welcome']);

Route::get('/service',[FrontendController::class,'service']);



Route::get('/contact',[FrontendController::class,'contact']);