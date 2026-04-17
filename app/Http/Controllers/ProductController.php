<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Reources\ProductRecource;

class ProductController extends Controller
{
    public function index(){
        return ProductResource::collection(Product::all());
    }
}
