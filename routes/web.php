<?php

use App\Http\Controllers\Main\MainController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('landing');
});

Route::middleware(['auth'])->group(function () {
    //GET Routes
    Route::get('/dashboard', [MainController::class, 'dashboard']);
    Route::get('/materials', [MainController::class, 'viewstock']);

    Route::get('/products', [MainController::class, 'viewproduct']);
    Route::get('/products/detail/{id}', [MainController::class, 'productdetail']);
    Route::get('/products/compositions/{id}', [MainController::class, 'productComposition']);
    Route::get('/products/compositions/{id}/add', [MainController::class, 'addComposition']);


    Route::get('/partner', [MainController::class, 'viewpartner']);
    Route::get('/partner/detail/{id}', [MainController::class, 'partnerdetail']);

    Route::get('/newitem', [MainController::class, 'newitem']);

    Route::get('/newpartner', [MainController::class, 'newpartner']);

    Route::get('/transactions', [MainController::class, 'tr'])->name('transactions');
    Route::get('/transactions/detail/{id}', [MainController::class, 'trdetail']);
    Route::get('/transactions/new', [MainController::class, 'trcreate']);

    Route::get('/production', [MainController::class, 'productionlist'])->name('productions');
    Route::get('/production/detail/{id}', [MainController::class, 'productiondetail']);

    // POST route
    Route::post('/addnewitem', [MainController::class, 'addnewitem']);
    Route::post('/addnewpartner', [MainController::class, 'addnewpartner']);
    Route::post('/products/compositions/{id}/store', [MainController::class, 'storeComposition']);
    Route::post('/transactions/add', [MainController::class, 'addtr']);

    // PUT route
    Route::put('/partner/detail/{id}/update', [MainController::class, 'partneredit']);
    Route::put('/products/compositions/{productid}/edit', [MainController::class, 'updateCompositions']);
    
    // DELETE Route
    Route::delete('/products/compositions/{produk}/del', [MainController::class, 'destroy']);
});

//Auth
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');