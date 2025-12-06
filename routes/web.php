<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DemoLoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Public routes - FIXED: Redirect jika sudah login
Route::get('/', function () {
    // Jika user sudah login, redirect ke dashboard
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    
    // Jika belum login, tampilkan halaman landing
    return view('landing');
})->name('home');

// Demo quick-login (development only) for convenience
Route::get('/demo-login/{role}', [DemoLoginController::class, 'login'])->name('demo.login');

// Development helper: force logout (non-production only)
if (! app()->environment('production')) {
    Route::get('/dev-logout', function () {
        \Illuminate\Support\Facades\Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('dev.logout');
}

// Main dashboard route - SEMUA ROLE KE DASHBOARD YANG SAMA
Route::get('/dashboard', function () {
    try {
        $totalProducts = \App\Models\Product::count();
        
        // Cek apakah kolom stock ada sebelum query
        $hasStockColumn = \Schema::hasColumn('products', 'stock');
        $lowStockProducts = $hasStockColumn ? \App\Models\Product::where('stock', '<', 10)->count() : 0;
        
        $totalStockIn = \App\Models\StockMovement::where('type', 'in')->sum('quantity');
        $totalStockOut = \App\Models\StockMovement::where('type', 'out')->sum('quantity');
        $recentProducts = \App\Models\Product::latest()->limit(5)->get();
        $recentStockMovements = \App\Models\StockMovement::with('product')->latest()->limit(5)->get();
        
        return view('dashboard', compact(
            'totalProducts',
            'totalStockIn',
            'totalStockOut', 
            'lowStockProducts',
            'recentProducts',
            'recentStockMovements',
            'hasStockColumn'
        ));
    } catch (\Exception $e) {
        // Fallback jika ada error
        return view('dashboard', [
            'totalProducts' => \App\Models\Product::count(),
            'totalStockIn' => 0,
            'totalStockOut' => 0,
            'lowStockProducts' => 0,
            'recentProducts' => collect(),
            'recentStockMovements' => collect(),
            'hasStockColumn' => false,
            'error' => $e->getMessage()
        ]);
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard stats API
Route::get('/dashboard/stats', function () {
    try {
        $hasStockColumn = \Schema::hasColumn('products', 'stock');
        
        $stats = [
            'totalProducts' => \App\Models\Product::count(),
            'totalStockIn' => \App\Models\StockMovement::where('type', 'in')->sum('quantity'),
            'totalStockOut' => \App\Models\StockMovement::where('type', 'out')->sum('quantity'),
            'lowStockProducts' => $hasStockColumn ? \App\Models\Product::where('stock', '<', 10)->count() : 0,
            'userRole' => auth()->user()->role ?? 'user',
            'hasStockColumn' => $hasStockColumn
        ];

        return response()->json($stats);
    } catch (\Exception $e) {
        return response()->json([
            'totalProducts' => 0,
            'totalStockIn' => 0,
            'totalStockOut' => 0,
            'lowStockProducts' => 0,
            'userRole' => 'user',
            'hasStockColumn' => false,
            'error' => $e->getMessage()
        ]);
    }
})->name('dashboard.stats');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Settings routes
Route::middleware('auth')->group(function () {
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings');
});

// Inventory routes (products, stock movements, reports)
Route::middleware('auth')->group(function () {
    // Products routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('products.index');
        Route::get('/create', [ProductController::class, 'create'])->name('products.create')->middleware('role:admin');
        Route::post('/', [ProductController::class, 'store'])->name('products.store')->middleware('role:admin');
        Route::get('/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')->middleware('role:admin');
        Route::put('/{product}', [ProductController::class, 'update'])->name('products.update')->middleware('role:admin');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy')->middleware('role:admin');
        
        // Additional product routes
        Route::get('/low-stock', function () {
            try {
                $hasStockColumn = \Schema::hasColumn('products', 'stock');
                $products = $hasStockColumn ? \App\Models\Product::where('stock', '<', 10)->get() : collect();
                return view('products.low-stock', compact('products', 'hasStockColumn'));
            } catch (\Exception $e) {
                return view('products.low-stock', ['products' => collect(), 'hasStockColumn' => false]);
            }
        })->name('products.lowStock');
    });

    // Stock Movements routes
    Route::prefix('stock-movements')->group(function () {
        Route::get('/', [StockMovementController::class, 'index'])->name('stock-movements.index');
        Route::get('/create', [StockMovementController::class, 'create'])->name('stock-movements.create')->middleware('role:admin,gudang');
        Route::post('/', [StockMovementController::class, 'store'])->name('stock-movements.store')->middleware('role:admin,gudang');
        Route::get('/{stockMovement}', [StockMovementController::class, 'show'])->name('stock-movements.show');
        Route::get('/{stockMovement}/edit', [StockMovementController::class, 'edit'])->name('stock-movements.edit')->middleware('role:admin,gudang');
        Route::put('/{stockMovement}', [StockMovementController::class, 'update'])->name('stock-movements.update')->middleware('role:admin,gudang');
        Route::delete('/{stockMovement}', [StockMovementController::class, 'destroy'])->name('stock-movements.destroy')->middleware('role:admin');
    });

// Reports routes
Route::prefix('reports')->group(function () {
    Route::get('/', function () {
        try {
            $hasStockColumn = \Schema::hasColumn('products', 'stock');
            $totalProducts = \App\Models\Product::count();
            $totalStockIn = \App\Models\StockMovement::where('type', 'in')->sum('quantity');
            $totalStockOut = \App\Models\StockMovement::where('type', 'out')->sum('quantity');
            $lowStockCount = $hasStockColumn ? \App\Models\Product::where('stock', '<', 10)->count() : 0;
            
            // Tambahkan data products dan movements untuk view
            $products = \App\Models\Product::withCount('stockMovements')->get();
            $movements = \App\Models\StockMovement::with('product')->latest()->limit(10)->get();
            
            return view('reports.index', compact(
                'totalProducts',
                'totalStockIn',
                'totalStockOut',
                'lowStockCount',
                'hasStockColumn',
                'products',
                'movements'
            ));
        } catch (\Exception $e) {
            return view('reports.index', [
                'totalProducts' => 0,
                'totalStockIn' => 0,
                'totalStockOut' => 0,
                'lowStockCount' => 0,
                'hasStockColumn' => false,
                'products' => collect(),
                'movements' => collect()
            ]);
        }
    })->name('reports.index');
    
    Route::get('/low-stock', function () {
        try {
            $hasStockColumn = \Schema::hasColumn('products', 'stock');
            $products = $hasStockColumn ? \App\Models\Product::where('stock', '<', 10)->get() : collect();
            return view('reports.low-stock', compact('products', 'hasStockColumn'));
        } catch (\Exception $e) {
            return view('reports.low-stock', ['products' => collect(), 'hasStockColumn' => false]);
        }
    })->name('reports.lowStock');
});
});

require __DIR__.'/auth.php';