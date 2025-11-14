<?php
// how to make the controler
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Controller; // ✅ حرف بزرگ App
use App\Http\Controllers\FirstController;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/user{id?}',[Controller::class.'show']);

Route::get('/test',[Controller::class,'jack']);
Route::get('/students',[Controller::class,'local']);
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



// the next slide
Route::get('/fcreate', [FirstController::class, 'create'])->name('data.create');
Route::post('/fcreate', [FirstController::class, 'store'])->name('data.store');
Route::get('/firsts', [FirstController::class, 'index'])->name('data.index');


