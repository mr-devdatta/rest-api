<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Users\UserController;
use App\Http\Controllers\Api\V1\Blogs\BlogController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('v1')->group(function () {
    
    Route::prefix('admin')->group(function () {

        Route::post('user/register', [UserController::class, 'userRegister']);
        Route::post('user/login', [UserController::class,'userLogin']);

        Route::middleware('auth:sanctum')->group(function () {

            Route::get('user/logout', [UserController::class,'userLogout']);

            // Blog Routes
            Route::post('blog/create', [BlogController::class,'blogCreate']);
            Route::put('blog/update/{blogId}', [BlogController::class,'blogUpdate']);
            Route::get('blog/list', [BlogController::class,'blogs']);
            Route::delete('blog/delete/{blogId}', [BlogController::class,'blogDelete']);
            
        });
        
    });

});
