<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\HomeProducts;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;
use Ramsey\Uuid\Type\Integer;

class DashboardController extends Controller
{
    public function allOrders()
    {
        $orders = Orders::all()->sortByDesc('created_at');
        return view('pages.allOrders', compact('orders'));
    }

    public function index()
    {
        $amountOrders = Orders::sum('total_price');
        $totalOrders = Orders::count();
        //get 10 newest order
        $orders = Orders::all()->take(10)->sortByDesc('created_at');
        // $order = Orders::find(10);
        // $user = $order->user;
        // dd($user->full_name);
        $products = Products::all();
        $productLowStock = Products::where('stock', '<=', 5)->count();
        $categories = Categories::all();
        $homeProductIds = HomeProducts::pluck('product_id')->toArray();
        // dd($categories);
        return view('pages.dashboard', compact(
            'amountOrders',
            'totalOrders',
            'orders',
            'products',
            'categories',
            'productLowStock',
            'homeProductIds'
        ));
    }

    public function addCategory(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|unique:categories,name',
                'description' => 'nullable|string',
            ]);

            $category = new Categories();
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();
            return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    public function addProductStock(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $product = Products::find($request->product_id);
            $product->stock += $request->quantity;
            $product->save();
            return redirect()->back()->with('success', 'Stok produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan stok produk: ' . $e->getMessage());
        }
    }

    public function deleteProduct($id)
    {
        try {
            $product = Products::findOrFail($id);
            $product->delete();
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function deleteCategory($id)
    {
        try {
            $category = Categories::findOrFail($id);
            $category->delete();
            return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }

    public function toggleHomeProduct(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'is_featured' => 'required|boolean',
            ]);

            $productId = $request->product_id;
            $isFeatured = $request->is_featured;

            if ($isFeatured) {
                HomeProducts::updateOrCreate(
                    ['product_id' => $productId],
                    ['caption' => 'Unggulan']
                );
                return response()->json(['success' => true, 'message' => 'Produk berhasil ditambahkan ke Unggulan.']);
            } else {
                HomeProducts::where('product_id', $productId)->delete();
                return response()->json(['success' => true, 'message' => 'Produk berhasil dihapus dari Unggulan.']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengubah status produk unggulan: ' . $e->getMessage()], 400);
        }
    }
}
