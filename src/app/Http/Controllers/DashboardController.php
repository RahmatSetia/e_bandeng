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
        //get 10 newest order
        $orders = Orders::all()->take(10)->sortByDesc('created_at');
        // $order = Orders::find(10);
        // $user = $order->user;
        // dd($user->full_name);
        return view('pages.dashboard', compact('amountOrders', 'totalOrders', 'orders'));
    }
}
