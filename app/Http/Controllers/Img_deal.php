<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use Carbon\Carbon;

class Img_deal extends Controller
{
    public function save(Request $request){
        $disk=Storage::disk('upload');
        $contents=$disk->get($request->picture);
        $name=Carbon::now()->format("Y_m_d_H_m_s");
        $file_name=$name.".jpg";
        Storage::put($file_name, $contents);
        return $name;
    }
    public function rewrite($id, Request $request){
        $old_name=Product::find($id);
        Storage::delete($old_name);
        $now_name=$this->save($request);
        return $now_name;
    }
    public function show($name){
        $name.=".jpg";
        $data=Storage::disk('public')->exists($name);
        return gettype($data);
    }
}