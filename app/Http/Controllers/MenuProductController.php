<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuProduct;
use Illuminate\Support\Facades\Storage;

class MenuProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = MenuProduct::query();

    // Filter harga minimum
    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }

    // Filter harga maksimum
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    // Filter produk diskon
    if ($request->filled('discount')) {
        if ($request->discount == '1') {
            $query->where('discount_percent', '>', 0);
        } elseif ($request->discount == '0') {
            $query->where('discount_percent', 0);
        }
    }

    // Filter kategori
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Sorting
    if ($request->sort == 'low_high') {
        $query->orderBy('price', 'asc');
    } elseif ($request->sort == 'high_low') {
        $query->orderBy('price', 'desc');
    } else {
        $query->latest();
    }

    // 🔹 Produk utama (grid)
    $menus = $query->paginate(8)->withQueryString();

    // 🔹 Produk terlaris (untuk Owl Carousel)
    $bestProducts = MenuProduct::where('sold', '>', 1) // hanya produk yang terjual lebih dari 1
        ->orderBy('sold', 'desc')
        ->take(10) // ambil 10 produk terlaris
        ->get();

    // 🔹 kirim dua-duanya ke view
    return view('menu_products.index', compact('menus', 'bestProducts'));

}


    public function bestProducts()
    {
        // Ambil semua produk terlaris berdasarkan 'sold' tertinggi dan terjual lebih dari 1
        $bestProducts = MenuProduct::where('sold', '>', 1)
            ->orderBy('sold', 'desc')
            ->get();

        // Kirim ke view
        return view('category.best-products', compact('bestProducts'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menu_products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,jfif,webp|max:2048'
        ]);

        // Jika discount_percent kosong, isi otomatis dengan 0
        $validated['discount_percent'] = $validated['discount_percent'] ?? 0;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu_images', 'public');
            $validated['image'] = $path;
        }

        MenuProduct::create($validated);

        return redirect()->route('menu-products.index')
                        ->with('success', 'Menu baru berhasil ditambahkan.');
    }

        /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu_product = MenuProduct::findOrFail($id);
        return view('menu_products.show', compact('menu_product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu_product = MenuProduct::findOrFail($id);
        return view('menu_products.edit', compact('menu_product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'discount_percent' => 'nullable|numeric|min:0|max:100',
        'stock' => 'required|integer|min:0',
        'category' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,jfif,webp|max:2048'
    ]);

    $menu_product = MenuProduct::findOrFail($id);

    if ($request->hasFile('image')) {
        if ($menu_product->image) {
            Storage::disk('public')->delete($menu_product->image);
        }
        $path = $request->file('image')->store('menu_images', 'public');
        $validated['image'] = $path;
    }

    $menu_product->update($validated);

    // 🔁 Redirect sesuai asal (kategori)
    if ($request->filled('from')) {
        return redirect($request->input('from'))->with('success', 'Menu berhasil diupdate.');
    }

    return redirect()->route('menu-products.index')->with('success', 'Menu berhasil diupdate.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu_product = MenuProduct::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($menu_product->image) {
            Storage::disk('public')->delete($menu_product->image);
        }

        $menu_product->delete();

        return redirect()->route('menu-products.index')->with('success', 'Menu berhasil dihapus.');
    }
}
