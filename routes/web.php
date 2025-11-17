<?php
// how to make the controler
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Controller; // ✅ حرف بزرگ App
use App\Http\Controllers\FirstController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\BookController;

//1
//the Route Paramesters
// Route::get('/user/{id}',function($id){
//     return "shenase karbar" . $id;
// }); // /user/21 or the other number -> shenase karbar 21
//الان این اجباریه
//2
//ولی این نیست
// Route::get('/users/{name?}', function ($name = 'mehman') {
//     return "hey " . $name ;
// });
//when you write nothing return hey mehman
//when you write  return hey whayt you type
//3
// Route::get('post/{category}/{id}' , function ($category,$id) {
//     return " dasteh " . $category . "<br/>" . "id " . $id;
// }) ;
// this the better
//4 اعتبار سنجی (validation)

// Route::get('/user/{id}',function ($id) {
//     return "shenase karbar " . $id;
// })->where('id', '[0-9]+') ;// + یعنی یک عدد بیشتر

// Route::get('/user/{name}',function($name){
//     return "name karbar " . $name;
// })->where("name" , '[ا-یa-zA-Z]+');

//now we use the controller

///////////////////////////////


Route::get('/welcome',[TableController::class,'welcome']);

Route::get('/bcreate',[BookController::class,'create'])->name('data.create');
Route::post('/bcreate',[BookController::class,'store'])->name('data.store');
Route::get('/bshow',[BookController::class,'index'])->name('data.index');
// the delete button
Route::delete('/books/{id}',[BookController::class,'destroy'])->name('data.destroy');

