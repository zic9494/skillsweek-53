<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Wellcome extends Controller
{
    
    public function show(){
        return view('welcome', ["CAPTCH" => "peko"]);
    }
}
