<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(12);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'harga' => str_replace(',', '', $request->harga),
        ]);
        
        $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,jpg,png',
        ]);

        $fotoName = 'noimage.png'; // default

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = $foto->hashName();
            Storage::disk('public')->put($fotoName, file_get_contents($foto));
        }

        Product::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
        ]);

        return redirect()->route('products.index')->with('success', 'Add Product Success!');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->merge([
            'harga' => str_replace(',', '', $request->harga),
        ]);
        
        $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|numeric',
        ]);

        $fotoName = $product->foto; // existing

        if ($request->hasFile('foto')) {
            // delete old foto
            if ($product->foto !== 'noimage.png') {
                Storage::disk('public')->delete($product->foto);
            }

            $foto = $request->file('foto');
            $fotoName = $foto->hashName();
            Storage::disk('public')->put($fotoName, file_get_contents($foto));
        }

        $product->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'foto' => $fotoName,
        ]);

        return redirect()->route('products.index')->with('success', 'Update Product Success!');
    }

    public function destroy(Product $product)
    {
        // delete foto
        if ($product->foto !== 'noimage.png') {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Delete Product Success!');
    }
}
