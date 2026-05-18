<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/car-models/{carBrand}', [ApiController::class, 'getCarModels']);
Route::get('/film-products/{filmBrand}', [ApiController::class, 'getFilmProducts']);
Route::get('/price', [ApiController::class, 'getPrice']);
Route::get('/available-films/{filmBrand}/{carModel}', [ApiController::class, 'getAvailableFilms']);
