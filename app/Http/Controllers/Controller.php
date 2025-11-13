<?php

namespace App\Http\Controllers; // ✅ این خط مهمه


use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    //
     public function show ($id){
    return "nemayeshe karbar" . $id ;
   }
   public function jack () {
    return view("test");
   }
   public function local () {
    
    return view("tableshow");
   }
}
