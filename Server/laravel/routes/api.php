<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;

Route::post('/addUser', [UserController::class, 'addUser']);
Route::delete('/deleteUser/{id}', [UserController::class, 'deleteUser']);
Route::get('/getUsers', [UserController::class, 'getUsers']);

Route::post('/addProduct', [ProductController::class, 'addProduct']);
Route::get('/getProducts', [ProductController::class, 'getProducts']);
Route::delete('/deleteProduct/{id}', [ProductController::class, 'deleteProduct']);
Route::put('/updateProduct/{id}', [ProductController::class, 'addProduct']);
Route::get('/getProduct/{id}', [ProductController::class, 'getProduct']);

Route::post('/addOrder', [OrderController::class, 'addOrder']);
Route::get('/getOrders', [OrderController::class, 'getOrders']);
Route::delete('/deleteOrder/{id}', [OrderController::class, 'deleteOrder']);

Route::get('/getCartProducts', [CartController::class, 'getCartProducts']);
Route::post('/addToCart', [CartController::class, 'addToCart']);
Route::delete('/deleteCartProduct/{id}', [CartController::class, 'deleteCartProduct']);
Route::put('/updateCartProduct/{id}', [CartController::class, 'updateCartProduct']);