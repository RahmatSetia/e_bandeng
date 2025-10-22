<?php

namespace App\Http\Controllers;

use App\Models\HomeProducts;
use App\Models\Products;

class HomeController extends Controller
{
    public function home()
    {
        $displayProducts = [];
        $homeProducts = HomeProducts::all();

        foreach ($homeProducts as $homeProduct) {
            $displayProducts[] = Products::where('id', $homeProduct->product_id)->get();
        }
        return view('pages.home', compact('displayProducts', 'homeProducts'));
    }
}
