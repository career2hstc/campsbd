<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {    return view('welcome'); });

// Dashboad has deactive because home page yield by extention and section
//Route::get('/', function () {    return view('frontend.dashboard'); });

Route::view('/','frontend.home')->name('home');
Route::view('/about','frontend.about')->name('about');
Route::view('/contact','frontend.contact')->name('contact');
// Use of Route prefix
Route::controller(PostController::class)->name('post.')->group(function()
{
Route::get('post/user_create','create')->name('create');
Route::post('post/store','store')->name('store');
Route::get('posts','index')->name('index');
Route::get('post/show/{id}','show')->name('show');
Route::get('post/edit/{id}','edit')->name('edit');
Route::put('post/update/{id}','update')->name('update');
Route::delete('post/delete/{id}','destroy')->name('destroy');

});
