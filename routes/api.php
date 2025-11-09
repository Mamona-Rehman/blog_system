<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController , PostController , CommentController};



Route::controller(AuthController::class)->group(function () {
    
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
    });
    
    Route::middleware('auth:api')->group(function () {
        Route::post('logout', 'logout');
        Route::prefix('posts')->group(function () {
            Route::controller(PostController::class)->group(function () {
           
                Route::post('create', 'create');
                 Route::put('{id}', 'update'); 
                 Route::delete('{id}', 'delete'); 
                

            });
            Route::controller(CommentController::class)->group(function(){
             Route::post('{id}/comments' , 'add');
            });
        });
    });

    Route::controller(PostController::class)->group(function () {
       Route::get('/posts' , 'getPublishedPost');
       Route::get('/posts/{id}' , 'getSinglePost');

    });
  
});

