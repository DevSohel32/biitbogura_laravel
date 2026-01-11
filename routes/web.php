<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('fontend.student.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//admin route
Route::get('/class-routine',function(){
    return view('backend.admin.class-routine');
});
Route::get('/cms',function(){
    return view('backend.admin.cms');
});
Route::get('/departments',function(){
    return view('backend.admin.departments');
});
Route::get('/gallery',function(){
    return view('backend.admin.gallery');
});
Route::get('/id-cards',function(){
    return view('backend.admin.id-cards');
});
Route::get('/library',function(){
    return view('backend.admin.library');
});
Route::get('/notices',function(){
    return view('backend.admin.notices');
});
Route::get('/payments',function(){
    return view('backend.admin.payments');
});
Route::get('/results',function(){
    return view('backend.admin.results');
});
Route::get('/settings',function(){
    return view('backend.admin.settings');
});
Route::get('/students',function(){
    return view('backend.admin.students');
});
Route::get('/teachers',function(){
    return view('backend.admin.teachers');
});
Route::get('/users-roles',function(){
    return view('backend.admin.users-roles');
});


