<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    //
   public function show ($id){
    return "nemayeshe karbar" . $id ;
   }
}
