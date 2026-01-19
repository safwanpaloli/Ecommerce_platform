<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sample;

Route::get('/users',[Sample::class,'get']);
