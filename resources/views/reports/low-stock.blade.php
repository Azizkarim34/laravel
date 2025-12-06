<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Rendah - Sistem Inventori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .card-header.bg-warning {
                background-color: #ffc107 !important;
                color: #000 !important;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3>📊 Laporan Stok Rendah</h3>
            <div>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                    ← Kembali ke Laporan
                </a>
                <a href="{{ route('stock-movements.create') }}" class="btn btn-success">
                    ➕ Tambah Stok
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    🖨️ Cetak Laporan
                </button>
            </div>
        </div>

        <!-- Print Header -->
        <div class="text-center mb-4 d-none d-print-block">
            <h3>Laporan Stok Rendah</h3>
            <p class="text-muted">Sistem Inventori - Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
        </div>

        @if(!$hasStockColumn)
            <div class="alert alert-warning no-print">
                <strong>Peringatan:</strong> Kolom 'stock' tidak ditemukan dalam tabel products. 
                Pastikan migrasi database sudah dijalankan dengan benar.
            </div>
        @endif

        @if($products->count() > 0)
            <!-- Products Table -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">
                            ⚠️ Produk dengan Stok Rendah (di bawah 10 unit)
                        </h6>
                        <div class="no-print">
                            <a href="{{ route('stock-movements.create') }}" class="btn btn-sm btn-success">
                                ➕ Tambah Stok
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Produk</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Kategori</th>
                                    <th class="no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                            @if($product->description)
                                                <br>
                                                <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-danger fs-6">{{ $product->stock }}</span>
                                        </td>
                                        <td>
                                            @if($product->category)
                                                <span class="badge bg-info">{{ $product->category }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="no-print">
                                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                            @can('update', $product)
                                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-success">
                                                    Edit
                                                </a>
                                            @endcan
                                            <a href="{{ route('stock-movements.create') }}?product_id={{ $product->id }}" 
                                               class="btn btn-sm btn-outline-warning" title="Tambah Stok untuk {{ $product->name }}">
                                                📥 Stok
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Total Produk Stok Rendah:</strong> 
                                <span class="badge bg-danger fs-6">{{ $products->count() }}</span>
                            </div>
                            <div class="col-md-4">
                                <strong>Stok Terendah:</strong> 
                                <span class="badge bg-danger fs-6">{{ $products->min('stock') }}</span>
                            </div>
                            <div class="col-md-4">
                                <strong>Rata-rata Stok:</strong> 
                                <span class="badge bg-info fs-6">{{ number_format($products->avg('stock'), 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-3 no-print">
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>💡 Tips:</strong> Gunakan tombol "Tambah Stok" untuk mengisi ulang stok produk yang rendah
                                </div>
                                <a href="{{ route('stock-movements.create') }}" class="btn btn-success btn-sm">
                                    ➕ Tambah Stok untuk Semua Produk
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- No Low Stock Products -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="text-success mb-3">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                    <h5 class="text-success">🎉 Tidak Ada Stok Rendah</h5>
                    <p class="text-muted">Semua produk memiliki stok yang cukup (≥ 10 unit)</p>
                    <div class="no-print">
                        <a href="{{ route('stock-movements.create') }}" class="btn btn-primary mt-2">
                            ➕ Tambah Stok Baru
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-info mt-2">
                            📦 Kelola Produk
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Recommendations -->
        @if($products->count() > 0)
            <div class="card mt-4 no-print">
                <div class="card-header bg-light">
                    <h6 class="card-title mb-0">📋 Rekomendasi Tindakan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">✅ <strong>Segera lakukan restock</strong> untuk produk dengan stok rendah</li>
                                <li class="mb-2">✅ <strong>Monitor stok secara berkala</strong> untuk menghindari kehabisan</li>
                                <li class="mb-2">✅ <strong>Klik tombol "Tambah Stok"</strong> untuk mengisi ulang stok</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">✅ <strong>Atur minimum stok</strong> untuk mendapatkan notifikasi lebih awal</li>
                                <li class="mb-2">✅ <strong>Buat purchase order</strong> untuk produk yang hampir habis</li>
                                <li class="mb-2">✅ <strong>Gunakan laporan ini</strong> sebagai panduan restock</li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Quick Action Buttons -->
                    <div class="mt-3 text-center">
                        <a href="{{ route('stock-movements.create') }}" class="btn btn-success me-2">
                            🚀 Tambah Stok Sekarang
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                            📦 Lihat Semua Produk
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="mt-4 text-center text-muted no-print">
            <small>Laporan dihasilkan secara otomatis oleh Sistem Inventori</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-remove no-print class after printing
        window.onafterprint = function() {
            document.querySelectorAll('.no-print').forEach(el => {
                el.classList.remove('no-print');
            });
        };
    </script>
</body>
</html>