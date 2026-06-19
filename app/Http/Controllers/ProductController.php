<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest; // Mengimpor file validasi khusus

class ProductController extends Controller
{
    public function index()
    {
        // Menggunakan pagination sesuai best practice untuk performa
        $products = Product::latest()->paginate(10);
        
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(ProductRequest $request)
    {
        // Menyimpan data hanya yang sudah divalidasi oleh ProductRequest
        Product::create($request->validated());

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        // Biarkan kosong jika tidak ada halaman detail khusus
    }

    public function edit(Product $product)
    {
        // Route Model Binding otomatis mencari data produk, tidak perlu findOrFail()
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        // Memperbarui data menggunakan data yang aman dan tervalidasi
        $product->update($request->validated());

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Route Model Binding otomatis mencari data yang akan dihapus
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Data produk berhasil dihapus!');
    }
}