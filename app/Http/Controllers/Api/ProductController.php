<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products
     * 
     * Menampilkan daftar semua produk elektronik seperti TV, Kulkas, AC, dll.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json(['data' => $products]);
    }

    /**
     * Get single product
     * 
     * Menampilkan detail satu produk berdasarkan ID yang dipilih.
     */
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json($product);
    }

    /**
     * Create new product
     * 
     * Menambahkan produk baru ke dalam database.
     * 
     * @bodyParam nama string required Nama produk. Example: TV Samsung
     * @bodyParam deskripsi string required Deskripsi produk. Example: Smart TV 4K
     * @bodyParam harga int required Harga produk. Example: 4500000
     * @bodyParam foto string optional URL foto produk. Example: tv.jpg
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|integer',
            'foto' => 'nullable|string'
        ]);

        $product = Product::create($validated);
        return response()->json($product, 201);
    }

    /**
     * Update product
     * 
     * Mengubah data produk yang sudah ada berdasarkan ID.
     * 
     * @bodyParam nama string optional Nama produk. Example: TV Samsung 50"
     * @bodyParam deskripsi string optional Deskripsi produk. Example: Smart TV 4K UHD
     * @bodyParam harga int optional Harga produk. Example: 5500000
     * @bodyParam foto string optional URL foto produk. Example: tv_samsung.jpg
     */
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->update($request->all());
        return response()->json($product);
    }

    /**
     * Delete product
     * 
     * Menghapus produk dari database berdasarkan ID.
     */
    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();
        return response()->json(['message' => 'Product deleted successfully']);
    }
}