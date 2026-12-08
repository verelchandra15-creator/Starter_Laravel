<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private array $messages = [
        'code.required' => 'Kode produk wajib diisi.',
        'code.max' => 'Kode produk maksimal 30 karakter.',
        'code.unique' => 'Kode produk sudah terdaftar.',
        'name.required' => 'Nama produk wajib diisi.',
        'name.max' => 'Nama produk maksimal 150 karakter.',
        'unit.required' => 'Satuan produk wajib diisi.',
    ];

    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('master.products', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:products,code',
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:80',
            'unit' => 'required|string|max:20',
            'description' => 'nullable|string',
        ], $this->messages);
        Product::create($data);
        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:products,code,' . $product->id,
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:80',
            'unit' => 'required|string|max:20',
            'description' => 'nullable|string',
        ], $this->messages);
        $product->update($data);
        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
