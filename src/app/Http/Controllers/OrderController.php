<?php

namespace App\Http\Controllers;

use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Products;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        //get orders filter by user.
        $orders = Orders::with('orderItems.product')->where('user_id', auth()->id())->orderByDesc('created_at')->get();
        return view('orders.index', compact('orders'));
    }

    public function success(Orders $order)
    {
        return view('orders.success', compact('order'));
    }
}
