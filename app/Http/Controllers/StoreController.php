<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Product;

class StoreController extends Controller
{
    public function index(){
    	$product=Product::all();
    	return view('store.home',['products'=>$product]);
    }
    public function cart(){
    	return view('store.details');
    }
}
