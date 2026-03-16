<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Product;

class log_in extends Controller
{
    public function inp_data(Request $request){
        $key=$request->CAPTCH;
        $times=$request->times;
        $contend =$request->validate([
            "user_id" => "required",
            "passwd" => "required"
        ]);
        
        if ($times>=2){
            return redirect()->route('log_in_error');
        }

        $member = Member::where("account", $request["user_id"])->get("passwd")->toArray();
        $right = Member::where("account", $request["user_id"])->get("right")->toArray();
        if ($key!=$request["captch"] || $member[0]["passwd"]!=$request["passwd"]){
            $times=intval($times)+1;
            return redirect()->route('fail_log_in',['times'=>$times]);
        }
        $products=Product::all();
        return view('main_page',["test"=>1, "right" => (int)$right[0]["right"],"products"=>$products,"edit"=>0]);
    }
}
