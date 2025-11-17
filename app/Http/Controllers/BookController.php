<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    //
    public function create () {
        return view ('bcreate');
    }
    public function store (Request $request) { // Request $request داده هارو از فرم میگیره

        $request->validate([
            'name'=> 'required|string|max:255',
            'email'=> 'required|string|max:255',

        ]);

        Book::create($request->all());
        // Book name the database i bold in line 6
        // ::create() // means you should be create this ...
        //$request->all() all the data


        return redirect()->route('data.index')->with('success', 'داده ذخیره شد!');
        // خب این یکمی پیچیدتره
        // میگه کاربر رو در آخر به صفحه داده ها ببر و بهش بگو که ذخیره شده
        // redirect یعنی هدایت بکن
        //->route('data.index') یعنی برو به صفحه این
        // در اخرم
        //with('success', ...) = "یک پیام موفقیت نشان بده"
        //این رو نشون بده
    }


    public function index () {
        $data = Book::all();
        return view('bshow' , compact('data'));
    }

    // the delete button
    public function destroy ($id){
        $book = Book::find($id); // find the id of the table book
        $book->delete(); // delete the book
        return redirect()->route('data.index')->with('success');
    }
}
