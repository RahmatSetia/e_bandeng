<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Products;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        // dd($cartItems);
        return view('cart.index', compact('cartItems'));
    }

    //add cart items
    public function addToCart($productId)
    {
        $userId = auth()->id();
        $product = Products::find($productId);
        if (!$product) {
            return redirect()->route('cart')->with('error', 'Produk tidak ditemukan!');
        }

        // Validasi stok
        $existingItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        $newQty = $existingItem ? $existingItem->quantity + 1 : 1;
        if ($newQty > $product->stock) {
            return redirect()->route('cart')->with('error', 'Stok produk tidak mencukupi!');
        }

        if ($existingItem) {
            $existingItem->quantity = $newQty;
            $existingItem->save();
            return redirect()->route('cart')->with('success', 'Jumlah produk di keranjang bertambah!');
        } else {
            $item = new Cart([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1
            ]);
            $item->save();
            return redirect()->route('cart')->with('success', 'Produk ditambahkan ke keranjang!');
        }
    }

    public function removeFromCart($itemId){
        $item = Cart::find($itemId);
        if ($item && $item->user_id == auth()->id()) {
            $item->delete();
            return redirect()->route('cart')->with('success', 'Produk dihapus dari keranjang!');
        } else {
            return redirect()->route('cart')->with('error', 'Produk tidak ditemukan di keranjang!');
        }
    }
}
