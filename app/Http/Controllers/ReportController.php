<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $products = Product::withCount('stockMovements')->orderBy('name')->get();
        $movements = StockMovement::with('product')->latest()->limit(100)->get();
        return view('reports.index', compact('products','movements'));
    }
}
