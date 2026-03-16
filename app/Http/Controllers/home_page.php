<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Member;
use Illuminate\Http\Request;

class home_page extends Controller
{
    public function member_config(){
        $members=Member::all();
        return view('member_config',['members'=>$members]);
    }
    public  function product_config(){
        $products=Product::all();
        return view('edit_product',['products'=>$products,'edit'=>1]);
    }
    public function produck_find($what,$right){
        return view('find',["what"=>$what,'right'=>$right]);
    }
}
