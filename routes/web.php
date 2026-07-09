<?php

use App\Http\Controllers\Auth\Authcontroller;
use Illuminate\Support\Facades\Route;
// Route::middleware("auth:sanctum")->group(function () {
//     Route::get('/', function () {
//     return view('students.dashboard');
// });
// });
Route::get('/login',function(){
    return view("index");
})->name('login');

Route::middleware(['auth:sanctum','role:students'])->group(function () {
    Route::get('/',function(){
    return view('students.dashboard');
    });
});
Route::middleware(['auth:sanctum','role:teachers'])->group(function () {
    Route::get('/teacher/dashboard',function(){
    return view('teachers.dashboard');
    });
});
Route::middleware(['auth:sanctum','role:admin'])->group(function () {
    Route::get('/admin/dashboard',function(){
    return view('admin.dashboard');
    });
});
    



