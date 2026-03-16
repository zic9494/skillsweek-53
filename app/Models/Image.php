<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;
    protected $fillable=[
        "Image_path"
    ];

    public function Porduct(){
        return $this->hasOne(related: 'App\Models\Porduct');
    }
}
