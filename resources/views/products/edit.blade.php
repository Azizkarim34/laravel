<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h3>Edit Produk</h3>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('products.update', $product) }}">
                @csrf
                @method('PUT')
                <div class="row g-2">
                    <div class="col-md-4">
                        <input name="name" class="form-control" placeholder="Nama produk" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="col-md-2">
                        <input name="sku" class="form-control" placeholder="SKU" value="{{ old('sku', $product->sku) }}">
                    </div>
                    <div class="col-md-2">
                        <input name="price" class="form-control" placeholder="Harga" type="number" step="0.01" value="{{ old('price', $product->price) }}">
                    </div>
                    <div class="col-md-2">
                        <input name="quantity" class="form-control" placeholder="Jumlah" type="number" value="{{ old('quantity', $product->quantity) }}">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
</body>
</html>