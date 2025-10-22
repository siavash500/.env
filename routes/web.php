<?php
// how to make the controler 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/test' , function(){
//     return view("test");
// });
Route::get('/test', [TestController::class,'frist']);