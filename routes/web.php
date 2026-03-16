<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\log_in;
use App\Http\Controllers\home_page;
use App\Http\Controllers\Search;
use App\Http\Controllers\Edit;
use App\Http\Controllers\Captcha;
use App\Http\Controllers\Wellcome;
use App\Http\Controllers\Img_deal;

Route::get('/', [Wellcome::class, "show"])->name('root');

Route::get("/rendom", [Wellcome::class, "Rand"]);

Route::get('/token',function(){
    $token=csrf_token();
    return $token;
});

Route::get('/fail/{times}', function ($times) {
    $str="23456789abcdefghijkmnpqrstuvwxyzABCDEFGHIJKLMOPQRSTUBWXYZ";
    $key='';
    for ($i=0;$i<5;$i++){
        $key.=$str[rand(0,56)];
    };
    return view('welcome', ["CAPTCH" => $key,"times"=>$times]);
})->name('fail_log_in');


Route::get('/error' ,function(){
    return view('log_in_error');
})->name('log_in_error');

Route::post('/log_in',[log_in::class, 'inp_data'])->name('log_in');

Route::get("/Captcha_Img/{text}",[Captcha::class, "img_maker"]);

Route::get('/member_config',[home_page::class, 'member_config'])->name('member_config');

Route::get('/product_config',[home_page::class, 'product_config'])->name('product_config');

Route::get('/finder/{what}/{right}',[home_page::class, 'produck_find'])->name('produck_find');

Route::post("/search/{what}/{right}",[Search::class, 'search']);

Route::get('/edit/{what}/{id}',[Edit::class, 'show']);

Route::get('/product_Img/{name}',[Img_deal::class, "show"]);

Route::post('/change/{what}/{id}',[Edit::class, 'update']);

Route::get('/add/{what}',function($what){
    return view('add_page',["what"=>$what]);
});

Route::post("/create/{what}",[Edit::class, "create"]);

Route::post("/image_deal",[Img_deal::class, 'save']);