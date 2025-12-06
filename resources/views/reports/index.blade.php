<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3>Laporan Sistem Inventori</h3>

    <!-- Ringkasan Statistik -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <h3 class="card-text">{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Stok Masuk</h5>
                    <h3 class="card-text">{{ $totalStockIn }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Stok Keluar</h5>
                    <h3 class="card-text">{{ $totalStockOut }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Stok Rendah</h5>
                    <h3 class="card-text">{{ $lowStockCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="card-title mb-0">Daftar Semua Produk</h6>
        </div>
        <div class="card-body">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Stok</th>
                                <th>Total Pergerakan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>
                                        @if($hasStockColumn)
                                            <span class="badge {{ $product->stock < 10 ? 'bg-warning' : 'bg-success' }}">
                                                {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $product->stock_movements_count }}</span>
                                    </td>
                                    <td>
                                        @if($hasStockColumn && $product->stock < 10)
                                            <span class="badge bg-danger">Stok Rendah</span>
                                        @elseif($hasStockColumn)
                                            <span class="badge bg-success">Aman</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-3">
                    <p>Belum ada produk yang terdaftar</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Pergerakan Stok -->
    <div class="card">
        <div class="card-header">
            <h6 class="card-title mb-0">Riwayat Pergerakan Stok (10 Terbaru)</h6>
        </div>
        <div class="card-body">
            @if($movements->count() > 0)
                <div class="list-group">
                    @foreach($movements as $movement)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $movement->product->name ?? 'Produk Tidak Ditemukan' }}</strong>
                                    <div class="small text-muted">
                                        {{ $movement->created_at->format('d M Y H:i') }} — {{ $movement->note }}
                                    </div>
                                </div>
                                <div>
                                    <span class="badge {{ $movement->type == 'in' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $movement->type == 'in' ? '+' : '-' }}{{ $movement->quantity }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-3">
                    <p>Belum ada pergerakan stok</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Navigation -->
    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
        <div>
            <a href="{{ route('reports.lowStock') }}" class="btn btn-warning">
                Laporan Stok Rendah
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ Cetak Laporan
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>