<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('blog.index');
})->name('home');

Route::get('/register', [AuthController::class, 'showSignUp'])->name('register');
Route::post('/register', [AuthController::class, 'signUp'])->name('registration.register');

Route::get('/login', [AuthController::class, 'showFormLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.sudmit');

// Route::get('/dashboard', function(){
//     return view('dashboard');
// })->name('dashboard')->middleware('auth');

Route::post('/dashboard', [AuthController::class, 'logout'])->name('logout');

Route::get('/create', [BlogController::class, 'readCategories'])->name('create')
->middleware('auth');
Route::post('/create', [BlogController::class, 'createArticle'])->name('article.store')
->middleware('auth');

Route::get('/dashboard', [BlogController::class, 'dashBoardArticle'])->name('dashboard')->middleware('auth');



// Route::get('/', function () {
//     return view('blog.index');
// })->name('home');

// Route::get('/register', [AuthController::class, 'showSignUp'])->name('register');
// Route::post('/register', [AuthController::class, 'signUp'])->name('registration.register');

// Route::get('/login', [AuthController::class, 'showFormLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// // Dashboard - une seule route
// Route::get('/dashboard', [BlogController::class, 'dashBoard'])->name('dashboard')->middleware('auth');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// // Routes pour les articles
// Route::get('/create', [BlogController::class, 'create'])->name('create')->middleware('auth');
// Route::post('/create', [BlogController::class, 'store'])->name('article.store')->middleware('auth');
