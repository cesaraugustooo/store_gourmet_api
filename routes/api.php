<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RecipeController;
use App\Http\Controllers\Api\IngredientController;
use App\Http\Controllers\Api\CategoryController;
use App\Models\Recipe;
use App\Models\User;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('users', UserController::class);

Route::post('/register',[UserController::class,'store']);

Route::post('/login',[UserController::class,'login']);

Route::post('/admin/chefs/{user}/approve',[UserController::class,'approve'])->middleware('auth:sanctum');

Route::apiResource('recipes', RecipeController::class)->only(['index','show']);

Route::middleware(['auth:sanctum','chefs'])->group(function(){
    Route::apiResource('recipes', RecipeController::class)->except(['index','show']);
});

Route::apiResource('ingredients', IngredientController::class);

Route::get('/chef/my-recipes',[RecipeController::class,'index2'])->middleware(['auth:sanctum','chefs']);

Route::apiResource('categories', CategoryController::class);

Route::get('/admin/reports/sales',function(){
    if(auth()->user()->role != 'admin'){
        return response()->json(['message'=>'Unauthorized'],401);
    }
    return response()->json([
        'total_users'=>User::count(),
        'total_chefs'=>User::where('role','chef')->count(),
        'total_recipes'=>Recipe::count()

    ]);
})->middleware('auth:sanctum');



Route::get('/teste',function(){
    return Recipe::with(['user'])->get();
});