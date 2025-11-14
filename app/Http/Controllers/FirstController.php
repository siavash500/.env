<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\First;
class FirstController extends Controller
{
    //
    public function create () {
        return view('fcreate');
    }
    public function index () {
        $data = First ::all();
        
        return view('firsts',compact('data'));
    }
    //////

    public function store (Request $request)
    {
        $request->validate([
            'name' => "required|string|max:255",
            'email' => "required|string|max:255",
            'discription' => "required|string",

        ]);
        First::create($request->all());
        return redirect()->route('data.index')->with('success','Task created successfully.');



    }
}
