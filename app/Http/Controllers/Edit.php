<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Img_deal;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class Edit extends Controller
{
    function mebmer_update($id, $req){
        $data=Member::find($id);
        if ($req->del){
            $data->delete();
        }else{
            $data->name=$req->name;
            $data->account=$req->account;
            $data->passwd=$req->passwd;
            if ($req->right=="on")$data->right=0;
            else $req->right=1;
            $data->save();
        }
        return redirect()->route("member_config");
    }
    function product_update($id, $req){
        $data=Product::find($id);
        if ($req->del){
            $data->delete();
        }else{
            $now_name=(new Img_deal)->rewrite($id,$req);
            $data->img_link=$now_name;
            $data->name=$req->name;
            $data->description=$req->description;
            $data->prince=$req->price;
            $data->link=$req->link;
            if ($req->right=="on")return $data->right=0;
            else $req->right=1;
            $data->save();
            return $now_name;
        }
        
        return  redirect()->route("product_config");
    }
    function create_member($what, $req){
        $data=new Member;
        $data->name=$req->name;
        $data->passwd=$req->passwd;
        $data->account=$req->account;
        if (!$req->right)$data->right=1;
        else $data->right=0;
        $data->save();
        return redirect()->route("member_config");
    }
    function create_product($what, $req){
        $data=new Product;
        $data->img_link=(new Img_deal)->save($request);
        $data->name=$req->name;
        $data->description=$req->description;
        $data->prince=$req->price;
        $data->link=$req->link;
        $data->style=$req->style;
        $data->save();
        return redirect()->route("product_config");
    }
    public function show($what, $id){
        if ($what=='member'){
            $id=(int)$id;
            $data=Member::where('id', $id)->get();
            return view('edit_page', ["what"=>$what,"data">$data[0]]);
        }elseif($what=='product'){
            $id=(int)$id;
            $data=Product::where('id', $id)->get();
            return view('edit_page', ["what"=>$what,"data"=>$data[0]]);
        }
        
    }
    public function update($what, $id, Request $request){
        if ($what=="member"){
            return $this->mebmer_update($id, $request);
        }elseif($what=="product"){
            return $this->product_update($id, $request);
        }
    }
    public function create($what, Request $request){
        if ($what=="member"){
            $request->validate([
                "name" => "required",
                "passwd" => "required",
                "account"=>"required"
            ]);
            return $this->create_member($what, $request);
        }elseif($what=="product"){
            $request->validate([
                "name" => "required",
                "description" => "required",
                "price" => "required",
                "link" => "required",
                "style" => "required"
            ]);
            return $this->create_product($what, $request);
        }
    }
}
