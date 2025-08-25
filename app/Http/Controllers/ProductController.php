<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request) {
        $query = Product::orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != null) {
            $searchTerm = strtolower($request->search);

            $query->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"]);
        }

        $products = $query->get();

        return view("admin.index", compact('products'));
    }

    public function create() {
        return view("admin.create");
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:225',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Product::create($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!!');
    }

    public function edit(Product $product) {
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, Product $product) {
        $validatedData = $request->validate([
            'name' => 'required|string|max:225',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!!');
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!!');
    }
}
