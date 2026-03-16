<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Captcha extends Controller
{
    public function img_maker($text){
        $img = @imagecreatetruecolor(60, 25) or die("Error");
        $text_color= imagecolorallocate($img, 255, 255, 255);
        imagestring($img, 5, 5, 2, $text, $text_color);
        imagepng($img);
        imagedestroy($img);
        return $img;
    }
}
