<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Categories;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Products::all();
        $categories = Categories::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Products::findOrFail($id);
        $category = Categories::find($product->category_id)->name;
        return view('products.show', compact('product', 'category'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'category_id' => 'required',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'image'       => 'required|image|mimes:png|max:2048'
        ]);

        $file = $request->file('image');
        $imageName = uniqid();
        $destination = public_path('images/products/' . $imageName . '.jpg');

        $source = imagecreatefrompng($file);

        // Resize (maksimum 1080px untuk kualitas optimal & size kecil)
        $maxWidth = 1080;
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > $maxWidth) {
            $ratio = $maxWidth / $width;
            $newWidth = $maxWidth;
            $newHeight = $height * $ratio;

            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        } else {
            $resized = $source;
        }

        imagepng($resized, $destination, 7);

        // Hapus resource dari memory
        imagedestroy($source);
        imagedestroy($resized);

        // Simpan database
        try {
            Products::create(
                [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                    'category_id' => $request->category_id,
                    'image'       => $imageName
                ]
            );

            return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
        } catch (Exception $th) {
            return redirect()->back()->with('error', 'Error' . $th);
        }
    }

    public function removeProduct($itemId)
    {
        $item = Products::find($itemId);
        try {
            $item->delete();
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        } catch (Exception $th) {
            return redirect()->back()->with('error', 'Error: ' . $th);
        }
    }
}
