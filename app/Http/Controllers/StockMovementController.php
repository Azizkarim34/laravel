<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        $movements = StockMovement::with('product')->latest()->limit(50)->get();
        return view('stock-movements.index', compact('products', 'movements'));
    }

    public function create()
    {
        // form handled on index; keep route available if views link to it
        return redirect()->route('stock-movements.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->find($data['product_id']);

            if ($data['type'] === 'in') {
                $product->quantity += $data['quantity'];
            } else {
                $product->quantity = max(0, $product->quantity - $data['quantity']);
            }

            $product->save();

            StockMovement::create($data);
        });

        return redirect()->route('stock-movements.index')->with('status', 'Pergerakan stok berhasil dicatat.');
    }
}
