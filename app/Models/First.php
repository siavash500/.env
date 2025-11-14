<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class First extends Model
{
    //
    protected $table = "firsts";
    protected $fillable = [
        'name',
        'email',
        'discription'
    ];

}
