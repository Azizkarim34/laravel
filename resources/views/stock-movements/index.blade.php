<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stok - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📦 Pergerakan Stok</h3>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            ← Dashboard
        </a>
    </div>

    <!-- Status Message -->
    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body text-center py-3">
                    <h5>{{ $movements->where('type', 'in')->sum('quantity') }}</h5>
                    <small>Total Stok Masuk</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body text-center py-3">
                    <h5>{{ $movements->where('type', 'out')->sum('quantity') }}</h5>
                    <small>Total Stok Keluar</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body text-center py-3">
                    <h5>{{ $movements->count() }}</h5>
                    <small>Total Pergerakan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Movement Form -->
    @if(in_array(optional(Auth::user())->role, ['admin','gudang']))
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">➕ Catat Pergerakan Stok</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('stock-movements.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Produk</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">Pilih produk...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (stok: {{ $product->quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jenis</label>
                        <select name="type" class="form-select" required>
                            <option value="in">📥 Masuk</option>
                            <option value="out">📤 Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah</label>
                        <input name="quantity" class="form-control" type="number" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Catatan</label>
                        <input name="note" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button class="btn btn-primary w-100">💾</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="alert alert-info">
        <strong>Info:</strong> Hanya admin dan staff gudang yang dapat mencatat pergerakan stok.
    </div>
    @endif

    <!-- Recent Movements -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0">📋 Riwayat Pergerakan</h6>
            <span class="badge bg-primary">{{ $movements->count() }}</span>
        </div>
        <div class="card-body p-0">
            @if($movements->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($movements as $movement)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-1">
                                <strong>{{ $movement->product->name }}</strong>
                                <span class="badge ms-2 {{ $movement->type == 'in' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $movement->type == 'in' ? 'MASUK' : 'KELUAR' }}
                                </span>
                            </div>
                            @if($movement->note)
                            <div class="text-muted small">{{ $movement->note }}</div>
                            @endif
                            <div class="text-muted small">{{ $movement->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold fs-5 {{ $movement->type == 'in' ? 'text-success' : 'text-danger' }}">
                                {{ $movement->type == 'in' ? '+' : '-' }}{{ $movement->quantity }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <div class="text-muted">
                    <h5>📭 Belum ada pergerakan stok</h5>
                    <p>Mulai dengan mencatat stok masuk atau keluar</p>
                </div>
            </div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>