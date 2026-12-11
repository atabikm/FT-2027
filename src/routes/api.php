<?php 
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => response('ok'));
Route::get('/messages', [MessageController::class, 'index']);
Route::post('/messages', [MessageController::class, 'store']);
Route::get('/counter', function(){
    static $count = 0;
    return ++$count;
});