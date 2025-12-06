<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        // form creation handled on index for convenience; keep route if needed
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $user = Auth::user();
        if (! $user || ($user->role ?? 'gudang') !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang dapat mengubah produk.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $user = Auth::user();
        if (! $user || ($user->role ?? 'gudang') !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menghapus produk.');
        }

        $product->delete();
        return redirect()->route('products.index')->with('status', 'Produk berhasil dihapus.');
    }

    public function store(Request $request)
    {
        // Hanya admin yang boleh menambahkan produk
        $user = Auth::user();
        if (! $user || ($user->role ?? 'gudang') !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang dapat menambahkan produk.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
        ]);

        $data['price'] = $data['price'] ?? 0;
        $data['quantity'] = $data['quantity'] ?? 0;

        Product::create($data);

        return redirect()->route('products.index')->with('status', 'Produk berhasil ditambahkan.');
    }
}
