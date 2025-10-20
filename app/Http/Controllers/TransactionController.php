<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\MenuProduct;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Halaman checkout — bisa dari "Beli Sekarang" atau dari keranjang
     */
    public function checkout(Request $request)
    {
        // Checkout dari "Beli Sekarang"
        if ($request->has('menu_id') && $request->has('quantity')) {
            $menu = MenuProduct::find($request->menu_id);
            if (!$menu) {
                return redirect()->back()->with('error', 'Produk tidak ditemukan.');
            }

            $quantity = (int) $request->quantity;
            $harga = $menu->discount_percent
                ? $menu->price * (1 - $menu->discount_percent / 100)
                : $menu->price;

            $items = [[
                'id' => $menu->id,
                'name' => $menu->name,
                'quantity' => $quantity,
                'price' => $harga,
                'subtotal' => $harga * $quantity,
            ]];

            $total_amount = $harga * $quantity;

            return view('checkout.cart', [
                'items' => $items,
                'total_amount' => $total_amount,
                'fromBuyNow' => true
            ]);
        }

        // Checkout dari keranjang session
        $cart = session('cart', []);

        if (empty($cart)) {
            return view('checkout.cart', [
                'items' => [],
                'total_amount' => 0,
                'fromBuyNow' => false,
            ]);
        }

        // Pastikan setiap item punya 'id'
        $cart = array_map(function ($item) {
            return [
                'id' => $item['id'] ?? null,
                'name' => $item['name'] ?? '',
                'price' => $item['price'] ?? 0,
                'quantity' => $item['quantity'] ?? 1,
            ];
        }, $cart);

        $total_amount = collect($cart)->reduce(function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        return view('checkout.cart', [
            'items' => $cart,
            'total_amount' => $total_amount,
            'fromBuyNow' => false,
        ]);
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'courier' => 'required|string',
            'payment_method' => 'required|string',
            'total_amount' => 'required|numeric|min:0',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu_products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        $invoice = 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));

        $items_data = [];

        foreach ($request->items as $item) {
            $menu = MenuProduct::find($item['id']);
            $price = $menu->discount_percent
                ? $menu->price * (1 - $menu->discount_percent / 100)
                : $menu->price;

            // Kurangi stok produk
            if ($menu->stock >= $item['quantity']) {
                $menu->stock -= $item['quantity'];
                $menu->sold += $item['quantity'];
                $menu->save();
            } else {
                return back()->with('error', "Stok untuk {$menu->name} tidak mencukupi.");
            }

            $items_data[$menu->id] = [
                'name' => $menu->name,
                'price' => $price,
                'quantity' => $item['quantity'],
            ];
        }

        // Simpan transaksi
        $transaction = Transaction::create([
            'invoice' => $invoice,
            'user_id' => $user->id,
            'total_amount' => $request->total_amount,
            'items' => $items_data,
            'payment_method' => $request->payment_method,
            'courier' => $request->courier,
            'shipping_cost' => 0,
            'address' => $request->address,
            'payment_status' => 'Menunggu Pembayaran',
            'shipping_status' => 'Belum Dikirim'
        ]);

        // 🔹 Simpan cart session ke database sebelum hapus
        if (session()->has('cart')) {
            $user->cart = session('cart'); // Laravel otomatis cast array → JSON
            $user->save();
        }

        // 🔹 Hapus hanya item yang dibeli dari session cart
        $cart = session('cart', []);
        foreach ($request->items as $item) {
            $cart = array_filter($cart, function ($c) use ($item) {
                return $c['id'] != $item['id'];
            });
        }
        session(['cart' => $cart]); // update session

        return redirect()->route('transactions.show', $transaction->id)
                         ->with('success', 'Transaksi berhasil dibuat. Silakan lakukan pembayaran.');
    }

    /**
     * Detail transaksi
     */
    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan mengakses transaksi ini.');
        }

        return view('checkout.show', compact('transaction'));
    }

    /**
     * Konfirmasi pembayaran
     */
    public function confirmPayment(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan mengonfirmasi transaksi ini.');
        }

        $transaction->update(['payment_status' => 'Lunas']);

        return redirect()->route('transactions.history')
                         ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    /**
     * Riwayat transaksi user
     */
    public function history()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('checkout.history', compact('transactions'));
    }

    /**
     * Checkout khusus dari keranjang (opsional)
     */
    public function checkoutCart(Request $request)
    {
        $cart = session('cart', []);
        if (!is_array($cart) || empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong.');
        }

        // Pastikan semua item punya 'id'
        $cart = array_map(function ($item) {
            return [
                'id' => $item['id'] ?? null,
                'name' => $item['name'] ?? '',
                'price' => $item['price'] ?? 0,
                'quantity' => $item['quantity'] ?? 1,
            ];
        }, $cart);

        $total_amount = collect($cart)->reduce(function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        return view('checkout.cart', [
            'items' => $cart,
            'total_amount' => $total_amount,
            'fromBuyNow' => false,
        ]);
    }
}
