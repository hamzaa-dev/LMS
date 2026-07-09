<?php

use App\Http\Controllers\Auth\Authcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [Authcontroller::class, 'signin']);

  