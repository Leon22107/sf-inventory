<?php

use App\Http\Controllers\Main\MainController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('landing');
});

Route::middleware(['auth'])->group(function () {
    // GET route
    // Route::get('/dashboard', [MainController::class, 'dashboard']);
    // Route::get('/materials', [MainController::class, 'viewstock']);

    // Route::get('/products', [MainController::class, 'viewproduct']);
    // Route::get('/products/detail/{id}', [MainController::class, 'productdetail']);
    // Route::get('/products/compositions/{id}/', [MainController::class, 'Composition']);

    // Route::get('/partner', [MainController::class, 'viewpartner']);
    // Route::get('/partner/detail/{id}', [MainController::class, 'partnerdetail']);

    // Route::get('/newitem', [MainController::class, 'newitem']);

    // Route::get('/newpartner', [MainController::class, 'newpartner']);

    // // POST route
    // Route::post('/addnewitem', [MainController::class, 'addnewitem']);
    // Route::post('/addnewpartner', [MainController::class, 'addnewpartner']);
    // Route::post('/products/compositions/{id}/add', [MainController::class, 'addComposition']);

    // // PUT route
    // Route::put('/products/detail/{id}/update', [MainController::class, 'productdetailedit']);
    // Route::put('/partner/detail/{id}/update', [MainController::class, 'partneredit']);
});

Route::get('/dashboard', [MainController::class, 'dashboard']);
    Route::get('/materials', [MainController::class, 'viewstock']);

    Route::get('/products', [MainController::class, 'viewproduct']);
    Route::get('/products/detail/{id}', [MainController::class, 'productdetail']);
    Route::get('/products/compositions/{id}', [MainController::class, 'productComposition']);

    Route::get('/partner', [MainController::class, 'viewpartner']);
    Route::get('/partner/detail/{id}', [MainController::class, 'partnerdetail']);

    Route::get('/newitem', [MainController::class, 'newitem']);

    Route::get('/newpartner', [MainController::class, 'newpartner']);

    // Route::get('/transaction', [MainController::class, 'viewtransaction']);
    Route::get('/transactions', [MainController::class, 'tr']);

    // POST route
    Route::post('/addnewitem', [MainController::class, 'addnewitem']);
    Route::post('/addnewpartner', [MainController::class, 'addnewpartner']);

    // PUT route
    Route::put('/partner/detail/{id}/update', [MainController::class, 'partneredit']);
    Route::post('/products/compositions/{productid}/edit', [MainController::class, 'updateCompositions']);
    
    // DELETE Route
    Route::delete('/products/compositions/{produk}/del', [MainController::class, 'destroy']);

//Auth
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');