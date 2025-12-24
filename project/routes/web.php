<?php

use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/register','register');
Route::view('/login','login');
Route::post('/registeruser',[studentController::class,"register"]);
Route::view('/data',"data");
Route::get('/data',[studentController::class,"getstd"]);

Route::get('/sdelete/{id}',[studentController::class,"deletestd"]);
Route::get('/Sedit/{id}',[studentController::class,"Sedit"]);
Route::post('/updatestd/{id}',[studentController::class,"updatestd"]);

Route::get('/search',[studentController::class,"search"]);