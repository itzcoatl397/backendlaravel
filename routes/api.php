<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\BackendController;
use App\Http\Controllers\QueriesController;

Route::get("/test",function(){
    return "el backend esta funcionando";
});

Route::get("/backend/{id}", [BackendController::class, 'get']);
Route::get("/backend", [BackendController::class, 'getAll']);
Route::post("/backend", [BackendController::class, 'create']);

Route::put("/backend/{id}", [BackendController::class, 'update']);
Route::delete("/backend/{id}", [BackendController::class, 'delete']);



Route::get("/query", [QueriesController::class, 'get']);
Route::get("/query/{id}", [QueriesController::class, 'getById']);
