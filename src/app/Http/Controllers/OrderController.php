<?php

namespace App\Http\Controllers;

use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Products;
use App\Models\User;
use App\Models\UserAddresses;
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

    public function show($orderId)
    {
        $ongkir = 15000;
        $orderData = Orders::with('orderItems.product')->where('id', $orderId)->where('user_id', auth()->id())->firstOrFail();

        $address = UserAddresses::where('id', $orderData->shipping_address_id)->first();
        $addressLine = $address->address . ', ' . $address->city . ', ' . $address->province . ', ' . $address->postal_code;

        $items = OrderItems::where('order_id', $orderId)->get();

        $productIds = collect($items)->pluck('product_id')->toArray();

        $products = Products::whereIn('id', $productIds)->get()
            ->sortBy(function ($item) use ($productIds) {
                return array_search($item->id, $productIds);
            })
            ->values();

        $subtotal = $items->sum(fn($item) => $item->subtotal);

        $total = $subtotal + $ongkir;

        $notes = $orderData->notes;

        $order = [
            'id' => $orderData->id,
            'date' => $orderData->created_at,
            'status' => $orderData->status,
            'shipping_address' => $addressLine
        ];

        return view('orders.orderDetails', compact(
            'order',
            'items',
            'subtotal',
            'total',
            'notes',
            'addressLine',
            'products'
        ));
    }

    public function showAlternative($orderId)
    {
        return view('orders.orderDetails-v2', compact('orderId'));
    }

    public function showAlternative2($orderId)
    {
        return view('orders.orderDetails-v3', compact('orderId'));
    }
}
