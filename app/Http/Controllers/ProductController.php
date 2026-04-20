<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all(); // Mengambil semua data via Model
        return view('product', compact('products')); // Mengirim data ke View
    }
}
