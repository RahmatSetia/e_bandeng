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
            $product = Products::find($homeProduct->product_id);
            if ($product) {
                $displayProducts[] = [$product];
            }
        }
        return view('pages.home', compact('displayProducts', 'homeProducts'));
    }
}
