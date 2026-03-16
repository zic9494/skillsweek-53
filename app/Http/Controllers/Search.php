<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Member;
use Illuminate\Http\Request;

class Search extends Controller
{
    function member(Request $req){
        if ($req["search"]!=null){
            $members=Member::where($req["search_by"],$req["search"])->get();
        }else{
            $members=Member::orderBy($req["order_by"],$req["order"])->get();
        }
        return view('member_config',['members'=>$members]);
    }
    function Product($right, Request $req){
        if ($req["search"]!=null){
            $products=Product::where($req["search_by"],$req["search"])->get();
        }else{
            $products=Product::orderBy($req["order_by"],$req["order"])->get();
        }
        return view('main_page',['products'=>$products,'right'=>$right,'edit'=>0]);
    }
    function Edit_Product(Request $req){
        if ($req["search"]!=null){
            $products=Product::where($req["search_by"],$req["search"])->get();
        }else{
            $products=Product::orderBy($req["order_by"],$req["order"])->get();
        }
        return view('edit_product',['products'=>$products,'edit'=>1]);
    }
    public function search($what, $right, Request $request){
        if ($what=='member'){
            return $this->member($request);
        }elseif($what=='product'){
            return $this->Product($right, $request);
        }elseif($what=='edit_product'){
            return $this->Edit_Product($request);
        }
    }
}
