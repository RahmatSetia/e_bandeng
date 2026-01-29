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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function show()
    {
        $cartItems = session('checkout_items', collect());

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong atau tidak ada item yang dipilih.');
        }

        return view('checkout.show', compact(
            'cartItems',
            'ongkir'
        ));
    }

    public function checkout(Request $request)
    {
        $user_id = auth()->user()->id;
        $getModelAddress = UserAddresses::where('user_id', $user_id)
            ->where('is_default', 1);

        if (!$getModelAddress->exists()) {
            return redirect()->back()->with('error', 'Alamat utama tidak ditemukan. Silakan atur alamat utama terlebih dahulu.');
        }

        $getDefaultAddress = $getModelAddress->first();

        $defaultAddressId = $getDefaultAddress->id;

        $defaultAddress = $getDefaultAddress->recipient_name . ' - ' .
            $getDefaultAddress->address . ', ' .
            $getDefaultAddress->subdistrict . ', ' .
            $getDefaultAddress->district . ', ' .
            $getDefaultAddress->city . ', ' .
            $getDefaultAddress->province . ', ' .
            $getDefaultAddress->postal_code;

        $calculateShipping = $this->calculateShipping($getDefaultAddress->postal_code);
        $ongkir = collect($calculateShipping)
            ->filter(fn($item) => !empty($item['etd']) && $item['etd'] !== '-')
            ->sortBy('cost')
            ->values()
            ->first();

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
            'defaultAddress',
            'defaultAddressId',
            'ongkir',
            'products'
        ));
    }

    public function calculateShipping($destination_postal_code)
    {
        $originPostalCode = 50174;

        $response = Http::asForm()
            ->withHeaders([
                'key' => 'P4DXvrI1ac5fee8621e7ebd3rhI3qbd6',
            ])
            ->post('https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'origin'        => $originPostalCode,
                'destination'   => $destination_postal_code,
                'weight'        => 1000,
                'courier'       => 'jne',
                // 'courier'       => 'jne:sicepat:sap:jnt:ninja:tiki:anteraja:pos:wahana',
                'price'         => 'lowest',
            ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Gagal menghitung ongkir'
            ], 500);
        }

        return $response['data'];
    }


    public function getShippingCost(Request $request)
    {
        try {

            $request->validate([
                'address_id' => 'required|exists:user_addresses,id',
            ]);

            $address = UserAddresses::findOrFail($request->address_id);
            $postalCode = $address->postal_code;

            $cacheKey = "shipping_cost_postal_{$postalCode}";

            $ongkir = Cache::remember($cacheKey, now()->addHours(6), function () use ($postalCode) {

                $getOngkir = $this->calculateShipping($postalCode);

                return collect($getOngkir)
                    ->filter(fn($item) => !empty($item['etd']) && $item['etd'] !== '-')
                    ->sortBy('cost')
                    ->take(4)
                    ->values()
                    ->first();
            });

            return response()->json([
                'ongkir' => $ongkir,
                'formatted_cost' => number_format($ongkir['cost'], 0, ',', '.'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal menghitung ongkir',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function buyNow(Request $request)
    {
        $user_id = auth()->user()->id;
        $getModelAddress = UserAddresses::where('user_id', $user_id)
            ->where('is_default', 1);

        if (!$getModelAddress->exists()) {
            return redirect()->back()->with('error', 'Alamat utama tidak ditemukan. Silakan atur alamat utama terlebih dahulu.');
        }

        $getDefaultAddress = $getModelAddress->first();

        $defaultAddressId = $getDefaultAddress->id;

        $defaultAddress = $getDefaultAddress->recipient_name . ' - ' .
            $getDefaultAddress->address . ', ' .
            $getDefaultAddress->subdistrict . ', ' .
            $getDefaultAddress->district . ', ' .
            $getDefaultAddress->city . ', ' .
            $getDefaultAddress->province . ', ' .
            $getDefaultAddress->postal_code;

        $calculateShipping = $this->calculateShipping($getDefaultAddress->postal_code);
        $ongkir = collect($calculateShipping)
            ->filter(fn($item) => !empty($item['etd']) && $item['etd'] !== '-')
            ->sortBy('cost')
            ->values()
            ->first();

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
            'defaultAddress',
            'defaultAddressId',
            'ongkir',
            'products'
        ));
    }

    public function confirm(Request $request)
    {
        // dd($request);
        $user = auth()->user();
        $userId = $user->id;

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
                'cost_delivery' => $request->input('shipping_cost'),
                'subtotal_products' => $request->input('subtotal_products'),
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

                // Kurangi stok setiap produk
                $product = Products::find($product['id']);
                $product->update(['stock' => $product->stock - $quantity]);
            }

            Cart::where('user_id', $userId)
                ->whereIn('product_id', collect($items)->pluck('id'))
                ->delete();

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
