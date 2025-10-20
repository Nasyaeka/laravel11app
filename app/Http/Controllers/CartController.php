<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuProduct;

class CartController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Tambah produk ke keranjang
    public function add(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:menu_products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = MenuProduct::find($request->id);
        $cart = session('cart', []);

        $quantity = $request->quantity ?? 1;

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,       // 🔹 Tambahkan id di sini
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity
            ];
        }

        session(['cart' => $cart]);

        if ($request->ajax()) {
            $cart_count = collect(session('cart'))->sum('quantity');
            return response()->json(['count' => $cart_count]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ada di keranjang.'], 404);
        }

        $quantity = max(1, (int)$request->quantity);

        // Ambil produk dari DB
        $product = MenuProduct::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan.'], 404);
        }

        // Jika stok DB == 1 dan user mencoba set qty > 1 => tolak
        if ($product->stock == 1 && $quantity > 1) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi! Produk ini hanya tersedia 1 unit.'
            ]);
        }

        // Jika qty melebihi stok (umum) => tolak
        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi! Maksimal hanya ' . $product->stock
            ]);
        }

        // Lolos pengecekan → simpan
        $cart[$id]['quantity'] = $quantity;
        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }


    // Hapus satu item dari keranjang
    public function remove($id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Kosongkan seluruh keranjang
    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
