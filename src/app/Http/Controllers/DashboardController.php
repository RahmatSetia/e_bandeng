<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $amountOrders = Orders::sum('total_price');
        $totalOrders = Orders::count();
        $orders = Orders::all();
        return view('pages.dashboard', compact('amountOrders', 'totalOrders'));
    }
}
