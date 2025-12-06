<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📦 Daftar Produk</h3>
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

    <!-- Add Product Form (Admin Only) -->
    @if(optional(Auth::user())->role === 'admin')
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">➕ Tambah Produk Baru</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Produk</label>
                        <input name="name" class="form-control" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <input name="sku" class="form-control" placeholder="Kode SKU">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga</label>
                        <input name="price" class="form-control" placeholder="0" type="number" step="0.01">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Stok</label>
                        <input name="quantity" class="form-control" placeholder="0" type="number">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Products List -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0">📋 Semua Produk ({{ $products->count() }})</h6>
            @if(optional(Auth::user())->role !== 'admin')
                <small class="text-muted">Hanya admin yang dapat mengelola produk</small>
            @endif
        </div>
        
        <div class="card-body p-0">
            @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>SKU</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Update</th>
                            @if(optional(Auth::user())->role === 'admin')
                                <th width="120">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                            </td>
                            <td>
                                @if($product->sku)
                                    <code>{{ $product->sku }}</code>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($product->price)
                                    <span class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $product->quantity > 10 ? 'bg-success' : ($product->quantity > 0 ? 'bg-warning' : 'bg-danger') }}">
                                    {{ $product->quantity }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $product->updated_at->diffForHumans() }}</small>
                            </td>
                            @if(optional(Auth::user())->role === 'admin')
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-primary" title="Edit">
                                            ✏️
                                        </a>
                                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Hapus produk {{ $product->name }}?')">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-5">
                <div class="text-muted mb-3">
                    <h5>📭 Belum ada produk</h5>
                    <p>Mulai dengan menambahkan produk pertama Anda</p>
                </div>
                @if(optional(Auth::user())->role === 'admin')
                    <a href="#tambah-produk" class="btn btn-primary">➕ Tambah Produk Pertama</a>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Stats -->
    @if($products->count() > 0)
    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h5 class="text-primary">{{ $products->count() }}</h5>
                    <small class="text-muted">Total Produk</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h5 class="text-success">{{ $products->where('quantity', '>', 0)->count() }}</h5>
                    <small class="text-muted">Stok Tersedia</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h5 class="text-warning">{{ $products->where('quantity', 0)->count() }}</h5>
                    <small class="text-muted">Stok Habis</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-light">
                <div class="card-body text-center py-3">
                    <h5 class="text-info">{{ $products->avg('price') ? 'Rp ' . number_format($products->avg('price'), 0, ',', '.') : '-' }}</h5>
                    <small class="text-muted">Rata-rata Harga</small>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>