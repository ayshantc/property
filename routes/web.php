<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Models\Property;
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

Route::get('/', function () {
    return view('welcome',['propertys'=>property::all()]);
});

//seller
Route::get('signupseller',[SellerController::class,'signupshow']);
Route::post('signupseller',[SellerController::class,'signup']);
Route::get('signout',[SellerController::class,'signout']);
Route::get('Loginseller',[SellerController::class,'loginshow']);
Route::post('Loginseller',[SellerController::class,'login']);
// seller add property
Route::get('addproperty',[SellerController::class,'addshow']);
Route::post('addproperty',[SellerController::class,'add']);
// seller remove property
Route::get('removeproperty',[SellerController::class,'removeshow']);
Route::post('removeproperty',[SellerController::class,'remove']);
//edit property
Route::get('editproperty',[SellerController::class,'editshow']);
Route::post('editproperty',[SellerController::class,'edit']);

//user
Route::get('signup',[UserController::class,'show']);
Route::post('signup',[UserController::class,'signup']);
Route::get('Login',[UserController::class,'showlog']);
Route::post('Login',[UserController::class,'Login']);
//change password
Route::get('change',[UserController::class,'showchange']);
Route::post('change',[UserController::class,'change']);

//contact
Route::post('contactOwner',[ContactController::class,'contact']);
//messages
Route::get('Messages',[ContactController::class,'showmessages']);
//replay
Route::get('SellerMessages',[ContactController::class,'SellerMessages']);
Route::post('replay',[ContactController::class,'replay']);