<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function index(Request $request) {
        $query = Product::query();

        if ($request->has('search') && $request->search != null) {
            $searchTerm = strtolower($request->search);

            $query->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"]);
        }

        $products = $query->get();
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return view("cashier.index", compact('products', 'cart', 'total'));
    }

    public function addToCart(Request $request, Product $product) {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cashier.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!!');
    }

    public function removeFromCart(Request $request, Product $product) {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cashier.index')->with('success', 'Produk berhasil dihapus dari keranjang!!');
    }

    public function updateQuantity(Request $request, $id) {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $action = $request->input('action');

            if ($action === 'increment') {
                $cart[$id]['quantity']++;
            } else if ($action === 'decrement') {
                $cart[$id]['quantity']--;

                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                }
            }
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Jumlah produk berhasil diperbarui!!');
    }

    public function checkout(Request $request) {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cashier.index')->with('error', 'Keranjang kosong!!');
        }

        $transactionItems = [];
        $totalAmount = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product && $product->stock >= $item['quantity']) {
                $product->decrement('stock', $item['quantity']);
                $product->save();

                $transactionItems[] = [
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ];

                $totalAmount += ($item['price'] * $item['quantity']);
            } else {
                return redirect()->route('cashier.index')->with('error', 'Stok tidak cukup untuk produk: ' . $item['name']);
            }
        }

        Transaction::create([
            'total_amount' => $totalAmount,
            'items' => $transactionItems,
        ]);

        session()->forget('cart');

        return redirect()->route('cashier.index')->with('success', 'Pembayaran berhasil, terima kasih!!');
    }
}
