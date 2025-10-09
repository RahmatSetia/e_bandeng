<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Products::all();
        // Logika untuk menampilkan daftar produk
        return view('products.index', compact('products'));
    }
}
