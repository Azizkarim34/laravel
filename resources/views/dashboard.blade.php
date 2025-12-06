<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - {{ config('app.name', 'Laravel Inventory') }}</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root{
      --bg: #0a0e27;
      --sidebar: #0f1724;
      --accent: #5b8def;
      --neon-cyan: #00ffff;
      --neon-pink: #ff006e;
      --neon-blue: #667eea;
      --muted: #8892b0;
      --card: #1a2845;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      overflow-x: hidden;
    }

    body {
      background: linear-gradient(135deg, #0a0e27 0%, #1a0033 25%, #330033 50%, #1a0033 75%, #0a0e27 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: #fff;
      position: relative;
    }

    /* Animated orbs background */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background:
        radial-gradient(circle at 20% 30%, rgba(0, 255, 255, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(255, 0, 110, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 40% 80%, rgba(102, 126, 234, 0.08) 0%, transparent 50%);
      animation: orbShift 20s ease-in-out infinite;
      z-index: -1;
      pointer-events: none;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    @keyframes orbShift {
      0%, 100% {
        background:
          radial-gradient(circle at 20% 30%, rgba(0, 255, 255, 0.08) 0%, transparent 50%),
          radial-gradient(circle at 80% 70%, rgba(255, 0, 110, 0.08) 0%, transparent 50%),
          radial-gradient(circle at 40% 80%, rgba(102, 126, 234, 0.08) 0%, transparent 50%);
      }
      50% {
        background:
          radial-gradient(circle at 30% 40%, rgba(0, 255, 255, 0.12) 0%, transparent 50%),
          radial-gradient(circle at 70% 60%, rgba(255, 0, 110, 0.12) 0%, transparent 50%),
          radial-gradient(circle at 50% 70%, rgba(102, 126, 234, 0.12) 0%, transparent 50%);
      }
    }

    @keyframes neonGlow {
      0%, 100% {
        box-shadow: 0 0 10px rgba(0, 255, 255, 0.3), 0 0 20px rgba(0, 255, 255, 0.2);
      }
      50% {
        box-shadow: 0 0 20px rgba(0, 255, 255, 0.5), 0 0 30px rgba(0, 255, 255, 0.3);
      }
    }

    @keyframes neonGlowPink {
      0%, 100% {
        box-shadow: 0 0 10px rgba(255, 0, 110, 0.3), 0 0 20px rgba(255, 0, 110, 0.2);
      }
      50% {
        box-shadow: 0 0 20px rgba(255, 0, 110, 0.5), 0 0 30px rgba(255, 0, 110, 0.3);
      }
    }

    /* Sidebar */
    .app-shell {
      min-height: 100vh;
      display: flex;
      gap: 20px;
      position: relative;
      z-index: 1;
    }

    .sidebar {
      width: 260px;
      background: linear-gradient(180deg, rgba(14, 20, 30, 0.95) 0%, rgba(18, 30, 45, 0.95) 100%);
      color: #e6eef9;
      padding: 22px 18px;
      border-radius: 15px;
      border: 2px solid rgba(0, 255, 255, 0.2);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3), 0 0 30px rgba(0, 255, 255, 0.1);
      position: sticky;
      top: 16px;
      height: calc(100vh - 32px);
      animation: neonGlow 3s ease-in-out infinite;
      backdrop-filter: blur(10px);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 18px;
    }

    .brand .logo {
      width: 44px;
      height: 44px;
      display: grid;
      place-items: center;
      border-radius: 8px;
      background: linear-gradient(135deg, var(--neon-blue), #00ffff);
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.4), 0 6px 18px rgba(0, 255, 255, 0.2);
      animation: logoGlow 2s ease-in-out infinite;
    }

    @keyframes logoGlow {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }

    .nav-link.sidebar-link {
      color: rgba(230, 239, 249, 0.9);
      padding: 10px 12px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }

    .nav-link.sidebar-link:hover, .nav-link.sidebar-link.active {
      background: rgba(0, 255, 255, 0.1);
      border-left-color: var(--neon-cyan);
      transform: translateX(6px);
      color: var(--neon-cyan);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
    }

    .sidebar .small-muted {
      color: rgba(230, 239, 249, 0.6);
      font-size: 0.85rem;
    }

    /* Main content */
    .content-wrap {
      flex: 1;
      padding: 18px;
    }

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }

    .topbar h3 {
      background: linear-gradient(135deg, var(--neon-pink), var(--neon-cyan));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .search-box {
      max-width: 420px;
      width: 100%;
    }

    .search-box .form-control {
      background: rgba(26, 40, 69, 0.8);
      border: 2px solid rgba(0, 255, 255, 0.3);
      color: #fff;
      border-radius: 8px;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .search-box .form-control:focus {
      background: rgba(26, 40, 69, 0.9);
      border-color: var(--neon-cyan);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
      color: #fff;
    }

    .search-box .form-control::placeholder {
      color: rgba(230, 239, 249, 0.5);
    }

    .welcome-card {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.2) 0%, rgba(255, 0, 110, 0.1) 100%);
      border: 2px solid;
      border-image: linear-gradient(135deg, var(--neon-blue), var(--neon-pink)) 1;
      color: #fff;
      border-radius: 15px;
      padding: 24px;
      box-shadow: 0 0 30px rgba(102, 126, 234, 0.2), 0 0 50px rgba(0, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      animation: welcomeGlow 3s ease-in-out infinite;
    }

    @keyframes welcomeGlow {
      0%, 100% {
        box-shadow: 0 0 30px rgba(102, 126, 234, 0.2), 0 0 50px rgba(0, 255, 255, 0.1);
      }
      50% {
        box-shadow: 0 0 40px rgba(102, 126, 234, 0.3), 0 0 60px rgba(0, 255, 255, 0.15);
      }
    }

    .welcome-card h5 {
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    /* stat cards */
    .stat-card {
      background: linear-gradient(135deg, rgba(26, 40, 69, 0.8) 0%, rgba(30, 50, 80, 0.8) 100%);
      border: 2px solid rgba(0, 255, 255, 0.3);
      border-radius: 15px;
      padding: 18px;
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.1);
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.1), transparent);
      transition: left 0.5s;
    }

    .stat-card:hover {
      transform: translateY(-8px);
      border-color: var(--neon-cyan);
      box-shadow: 0 0 30px rgba(0, 255, 255, 0.3), 0 0 50px rgba(0, 255, 255, 0.1);
    }

    .stat-card:hover::before {
      left: 100%;
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: 10px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, rgba(0, 255, 255, 0.15), rgba(255, 0, 110, 0.15));
      border: 2px solid rgba(0, 255, 255, 0.3);
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.2);
      font-size: 1.3rem;
    }

    .stat-card .h4 {
      font-weight: 700;
      background: linear-gradient(135deg, var(--neon-cyan), var(--neon-blue));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .text-muted-sm {
      color: var(--muted);
      font-size: 0.9rem;
    }

    /* table styling */
    .card {
      background: linear-gradient(135deg, rgba(26, 40, 69, 0.8) 0%, rgba(30, 50, 80, 0.8) 100%);
      border: 2px solid rgba(0, 255, 255, 0.25);
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.08);
      backdrop-filter: blur(10px);
      color: #fff;
    }

    .card h6 {
      font-weight: 700;
      background: linear-gradient(135deg, var(--neon-cyan), var(--neon-pink));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: 0.5px;
    }

    .table {
      color: #fff;
    }

    .table thead th {
      border-color: rgba(0, 255, 255, 0.2);
      background: rgba(0, 255, 255, 0.05);
      color: var(--neon-cyan);
      font-weight: 600;
      border-bottom: 2px solid rgba(0, 255, 255, 0.3);
    }

    .table-light {
      background: rgba(0, 0, 0, 0.2) !important;
    }

    .table tbody tr {
      border-bottom: 1px solid rgba(0, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: rgba(0, 255, 255, 0.05) !important;
      box-shadow: inset 0 0 10px rgba(0, 255, 255, 0.1);
    }

    .table tbody tr td {
      vertical-align: middle;
      color: rgba(230, 239, 249, 0.9);
    }

    .badge {
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 6px;
      font-size: 0.8rem;
    }

    .badge.bg-danger {
      background: linear-gradient(135deg, rgba(255, 0, 110, 0.8), rgba(255, 51, 102, 0.8)) !important;
      box-shadow: 0 0 10px rgba(255, 0, 110, 0.3);
    }

    .badge.bg-success {
      background: linear-gradient(135deg, rgba(0, 255, 136, 0.8), rgba(0, 200, 136, 0.8)) !important;
      box-shadow: 0 0 10px rgba(0, 255, 136, 0.3);
    }

    /* button styling */
    .btn {
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.3s ease;
      letter-spacing: 0.5px;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--neon-blue), var(--neon-cyan));
      border: 2px solid var(--neon-cyan);
      color: #fff;
      box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, var(--neon-cyan), var(--neon-blue));
      box-shadow: 0 0 25px rgba(0, 255, 255, 0.5);
      transform: translateY(-2px);
      color: #fff;
    }

    .btn-success {
      background: linear-gradient(135deg, rgba(0, 255, 136, 0.8), rgba(0, 200, 136, 0.8));
      border: 2px solid rgba(0, 255, 136, 0.9);
      color: #fff;
      box-shadow: 0 0 15px rgba(0, 255, 136, 0.3);
    }

    .btn-success:hover {
      box-shadow: 0 0 25px rgba(0, 255, 136, 0.5);
      transform: translateY(-2px);
      color: #fff;
    }

    .btn-warning {
      background: linear-gradient(135deg, rgba(255, 193, 7, 0.8), rgba(255, 152, 0, 0.8));
      border: 2px solid rgba(255, 193, 7, 0.9);
      color: #fff;
      box-shadow: 0 0 15px rgba(255, 193, 7, 0.3);
    }

    .btn-warning:hover {
      box-shadow: 0 0 25px rgba(255, 193, 7, 0.5);
      transform: translateY(-2px);
      color: #fff;
    }

    .btn-outline-light {
      border: 2px solid var(--neon-cyan);
      color: var(--neon-cyan);
      background: transparent;
    }

    .btn-outline-light:hover {
      background: var(--neon-cyan);
      color: #0a0e27;
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.5);
    }

    .btn-danger {
      background: linear-gradient(135deg, rgba(255, 0, 110, 0.8), rgba(255, 51, 102, 0.8));
      border: 2px solid rgba(255, 0, 110, 0.9);
      color: #fff;
      box-shadow: 0 0 15px rgba(255, 0, 110, 0.3);
    }

    .btn-danger:hover {
      box-shadow: 0 0 25px rgba(255, 0, 110, 0.5);
      transform: translateY(-2px);
      color: #fff;
    }

    .small-muted {
      color: var(--muted);
      font-size: 0.9rem;
    }

    .small-muted:hover {
      color: var(--neon-cyan);
      text-decoration: none;
    }

    .chip {
      font-size: .75rem;
      padding: 8px 14px;
      border-radius: 20px;
      background: rgba(0, 255, 255, 0.15);
      border: 1px solid rgba(0, 255, 255, 0.4);
      color: var(--neon-cyan);
      font-weight: 600;
      box-shadow: 0 0 10px rgba(0, 255, 255, 0.2);
    }

    /* responsive adjustments */
    @media (max-width: 991px) {
      .sidebar {
        display: none;
      }
      .app-shell {
        padding: 12px;
      }
    }
  </style>
</head>
<body>
  <div class="container-fluid py-3">
    <div class="app-shell">
      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="brand">
          <div class="logo text-white"><i class="fas fa-boxes"></i></div>
          <div>
            <div class="fw-bold">{{ config('app.name', 'Inventory') }}</div>
            <div class="small-muted">Sistem Inventaris</div>
          </div>
        </div>

        <nav class="nav flex-column mb-3">
          <a class="nav-link sidebar-link active" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
          <a class="nav-link sidebar-link" href="{{ route('products.index') }}"><i class="fas fa-box"></i> Produk</a>
          <a class="nav-link sidebar-link" href="{{ route('stock-movements.index') }}"><i class="fas fa-warehouse"></i> Stok</a>
          <a class="nav-link sidebar-link" href="{{ route('reports.index') }}"><i class="fas fa-chart-line"></i> Laporan</a>
          <a class="nav-link sidebar-link" href="{{ route('settings') }}"><i class="fas fa-cog"></i> Pengaturan</a>
        </nav>

        <div class="mt-auto">
          <div class="small-muted mb-2">Pengguna</div>
          <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-gradient text-white d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px;background: linear-gradient(135deg, var(--neon-cyan), var(--neon-blue)) !important; box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="fw-semibold">{{ Auth::user()->name }}</div>
              <div class="small-muted">{{ Auth::user()->email }}</div>
            </div>
          </div>

          <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm w-100 mb-2"><i class="fas fa-user-edit me-2"></i>Profil</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-danger btn-sm w-100"><i class="fas fa-sign-out-alt me-2"></i>Keluar</button>
            </form>
          </div>
        </div>
      </aside>

      <!-- MAIN -->
      <main class="content-wrap">
        <div class="topbar">
          <div class="d-flex align-items-center gap-3">
            <h3 class="mb-0">Dashboard</h3>
            <span class="muted-sm">— Ringkasan aktivitas & produk</span>
          </div>

          <div class="d-flex align-items-center gap-2">
            <form class="search-box d-none d-md-block">
              <div class="input-group">
                <input class="form-control form-control-sm" placeholder="Cari produk, SKU, atau kategori..." type="search">
                <button class="btn btn-outline-light btn-sm" type="submit"><i class="fas fa-search"></i></button>
              </div>
            </form>

            <div class="d-flex align-items-center gap-2">
              <a class="btn btn-sm btn-primary" href="{{ route('products.create') }}"><i class="fas fa-plus me-1"></i>Tambah</a>
            </div>
          </div>
        </div>

        <!-- Welcome -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="welcome-card d-flex justify-content-between align-items-center">
              <div>
                <h5 class="mb-1">Selamat Datang, {{ Auth::user()->name }} 👋</h5>
                <div class="muted-sm">Semoga harimu menyenangkan — lihat ringkasan inventaris di bawah.</div>
              </div>
              <div class="text-end">
                <div class="chip">Role: <strong class="ms-1">{{ Auth::user()->role ?? 'user' }}</strong></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4">
          <div class="col-sm-6 col-lg-3">
            <div class="stat-card p-3">
              <div class="d-flex align-items-center">
                <div class="stat-icon text-info me-3"><i class="fas fa-boxes"></i></div>
                <div>
                  <div class="text-muted-sm">Total Produk</div>
                  <div class="h4 mb-0">{{ $totalProducts ?? 0 }}</div>
                </div>
              </div>
              <div class="mt-3">
                <a href="{{ route('products.index') }}" class="text-decoration-none small-muted"><i class="fas fa-eye me-1"></i> Lihat semua</a>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-lg-3">
            <div class="stat-card p-3">
              <div class="d-flex align-items-center">
                <div class="stat-icon text-success me-3"><i class="fas fa-arrow-down"></i></div>
                <div>
                  <div class="text-muted-sm">Stok Masuk</div>
                  <div class="h4 mb-0">{{ $totalStockIn ?? 0 }}</div>
                </div>
              </div>
              <div class="mt-3"><a href="{{ route('stock-movements.index') }}?type=in" class="text-decoration-none small-muted"><i class="fas fa-list me-1"></i> Riwayat</a></div>
            </div>
          </div>

          <div class="col-sm-6 col-lg-3">
            <div class="stat-card p-3">
              <div class="d-flex align-items-center">
                <div class="stat-icon text-info me-3"><i class="fas fa-arrow-up"></i></div>
                <div>
                  <div class="text-muted-sm">Stok Keluar</div>
                  <div class="h4 mb-0">{{ $totalStockOut ?? 0 }}</div>
                </div>
              </div>
              <div class="mt-3"><a href="{{ route('stock-movements.index') }}?type=out" class="text-decoration-none small-muted"><i class="fas fa-list me-1"></i> Riwayat</a></div>
            </div>
          </div>

          <div class="col-sm-6 col-lg-3">
            <div class="stat-card p-3">
              <div class="d-flex align-items-center">
                <div class="stat-icon text-warning me-3"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                  <div class="text-muted-sm">Stok Rendah</div>
                  <div class="h4 mb-0 text-warning">{{ $lowStockProducts ?? 0 }}</div>
                </div>
              </div>
              <div class="mt-3"><a href="{{ route('products.lowStock') }}" class="text-decoration-none small-muted"><i class="fas fa-search me-1"></i> Periksa</a></div>
            </div>
          </div>
        </div>

        <!-- Main panels -->
        <div class="row g-3">
          <div class="col-lg-8">
            <div class="card p-3">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Produk Terbaru</h6>
                <a href="{{ route('products.index') }}" class="small-muted">Lihat Semua</a>
              </div>

              <div class="table-responsive">
                <table class="table table-sm align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>SKU</th>
                      <th>Nama</th>
                      <th>Kategori</th>
                      <th>Harga</th>
                      <th>Stok</th>
                    </tr>
                  </thead>
                  <tbody>
                    @if(isset($recentProducts) && $recentProducts->count())
                      @foreach($recentProducts as $p)
                        <tr>
                          <td>{{ $p->sku ?? '-' }}</td>
                          <td>{{ $p->name }}</td>
                          <td>{{ $p->category->name ?? '-' }}</td>
                          <td>Rp {{ number_format($p->price ?? 0,0,',','.') }}</td>
                          <td>
                            @if(isset($p->stock) && $p->stock < 10)
                              <span class="badge bg-danger">{{ $p->stock ?? 0 }}</span>
                            @else
                              <span class="badge bg-success">{{ $p->stock ?? 0 }}</span>
                            @endif
                          </td>
                        </tr>
                      @endforeach
                    @else
                      <tr><td colspan="5" class="text-center text-muted py-5">Belum ada produk</td></tr>
                    @endif
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card p-3 mb-3">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Aktivitas Stok (minggu)</h6>
                <a href="{{ route('stock-movements.index') }}" class="small-muted">Lihat semua</a>
              </div>
              <div style="height:230px;">
                <canvas id="stockChart" style="max-height:230px;"></canvas>
              </div>
            </div>

            <div class="card p-3">
              <h6 class="mb-3">Quick Actions</h6>
              <div class="d-grid gap-2">
                @can('create', App\Models\Product::class)
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-2"></i>Tambah Produk</a>
                @endcan
                @can('create', App\Models\StockMovement::class)
                <a href="{{ route('stock-movements.create') }}" class="btn btn-success btn-sm"><i class="fas fa-arrow-down me-2"></i>Stok Masuk</a>
                <a href="{{ route('stock-movements.create') }}?type=out" class="btn btn-warning btn-sm"><i class="fas fa-arrow-up me-2"></i>Stok Keluar</a>
                @endcan
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const labels = {!! json_encode($stockChartLabels ?? ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']) !!};
    const dataIn = {!! json_encode($stockInData ?? [5,8,6,7,9,3,4]) !!};
    const dataOut = {!! json_encode($stockOutData ?? [2,3,1,2,4,1,0]) !!};

    const ctx = document.getElementById('stockChart');
    if(ctx){
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [
            {
              label: 'Masuk',
              data: dataIn,
              stack: 'stack1',
              borderRadius: 4,
              backgroundColor: 'rgba(0, 255, 136, 0.7)',
              borderColor: 'rgba(0, 255, 136, 1)',
              borderWidth: 1
            },
            {
              label: 'Keluar',
              data: dataOut,
              stack: 'stack1',
              borderRadius: 4,
              backgroundColor: 'rgba(255, 193, 7, 0.7)',
              borderColor: 'rgba(255, 193, 7, 1)',
              borderWidth: 1
            }
          ]
        },
        options: {
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: 'rgba(230, 239, 249, 0.9)',
                padding: 15,
                font: { size: 12, weight: '600' }
              }
            }
          },
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            x: {
              stacked: true,
              grid: { display: false },
              ticks: { color: 'rgba(230, 239, 249, 0.7)' }
            },
            y: {
              stacked: false,
              beginAtZero: true,
              ticks: { color: 'rgba(230, 239, 249, 0.7)' },
              grid: { color: 'rgba(0, 255, 255, 0.05)' }
            }
          }
        }
      });
    }
  </script>
</body>
</html>
