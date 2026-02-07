<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function soLuong($soLuong)
    {
        //Cach 1
        // return view('tintuc',['soLuong' =>$soLuong]);
        //Cach 2
        // return view('tintuc',compact(soLuong));
        //Cach 3
        // return view('tintuc')->with('soLuong',$soLuong);
    }
}
