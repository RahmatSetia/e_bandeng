<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\OrderItems;
use App\Models\Orders;
use App\Models\Products;
use App\Models\UserAddresses;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {

        $cartItems = session('checkout_items', collect());

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong atau tidak ada item yang dipilih.');
        }

        return view('checkout.show', compact('cartItems'));
    }

    public function checkout(Request $request)
    {
        $user_id = auth()->user()->id;
        $addresses = UserAddresses::where('user_id', $user_id)
            ->orderBy('id', 'desc')
            ->get();

        $rawData = $request->input('selected_data');
        $items = json_decode($rawData, true);

        // Ambil semua id produk
        $productIds = collect($items)->pluck('id')->toArray();

        // Ambil produk berdasarkan ID
        $products = Products::whereIn('id', $productIds)->get()
            ->sortBy(function ($item) use ($productIds) {
                return array_search($item->id, $productIds);
            })
            ->values();

        // total harga:
        $total = collect($items)->sum(fn($item) => $item['qty'] * $item['price']);

        return view('checkout.show', compact(
            'items',
            'total',
            'addresses',
            'products'
        ));
    }

    public function buyNow(Request $request)
    {
        $user_id = auth()->user()->id;
        $addresses = UserAddresses::where('user_id', $user_id)
            ->orderBy('id', 'desc')
            ->get();

        // Ambil produk berdasarkan ID
        $product = Products::find($request->input('product_id'));
        $products = collect([$product]);

        $items = [[
            'id' => $product->id,
            'qty' => 1,
            'price' => $product->price,
        ]];

        $total = $product->price;

        return view('checkout.show', compact(
            'items',
            'total',
            'addresses',
            'products'
        ));
    }

    public function confirm(Request $request)
    {
        // dd($request);
        $user = auth()->user();

        DB::beginTransaction();
        try {
            // 1️⃣ Buat order
            $order = Orders::create([
                'user_id' => $user->id,
                'order_date' => Carbon::now(),
                'total_price' => $request->input('total_price'),
                'status' => 'pending',
                'payment_method' => $request->input('payment_method'),
                'payment_status' => 'unpaid',
                'shipping_address_id' => $request->input('shipping_address_id'),
                'notes' => $request->input('notes') ?? '-',
            ]);

            // 2️⃣ Decode data produk & item
            $products = json_decode($request->input('products'), true);
            $items = json_decode($request->input('items'), true);

            foreach ($products as $index => $product) {
                $quantity = $items[$index]['qty'];
                $price = $product['price'];
                $subtotal = $quantity * $price;

                OrderItems::create([
                    'order_id' => $order->id,
                    'product_id' => $product['id'],
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);
            }

            DB::commit();

            // 🔄 Redirect ke halaman sukses
            return redirect()->route('orders.success', ['order' => $order->id])
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
}
