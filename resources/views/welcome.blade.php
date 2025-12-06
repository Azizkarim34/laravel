<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel Inventory') }}</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background: #0a0e27;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background with gradient */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, #0a0e27 0%, #1a0033 25%, #330033 50%, #1a0033 75%, #0a0e27 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            z-index: -2;
        }

        /* Floating orbs background */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(0, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 0, 110, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%);
            animation: orbShift 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes orbShift {
            0%, 100% {
                background:
                    radial-gradient(circle at 20% 30%, rgba(0, 255, 255, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 70%, rgba(255, 0, 110, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 40% 80%, rgba(102, 126, 234, 0.1) 0%, transparent 50%);
            }
            50% {
                background:
                    radial-gradient(circle at 30% 40%, rgba(0, 255, 255, 0.15) 0%, transparent 50%),
                    radial-gradient(circle at 70% 60%, rgba(255, 0, 110, 0.15) 0%, transparent 50%),
                    radial-gradient(circle at 50% 70%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
            }
        }

        /* Neon text glow effects */
        @keyframes neonGlow {
            0%, 100% {
                text-shadow:
                    0 0 10px #00ffff,
                    0 0 20px #00ffff,
                    0 0 30px #00ffff,
                    0 0 40px #0088ff,
                    0 0 70px #0088ff,
                    0 0 80px rgba(0, 136, 255, 0.5);
            }
            50% {
                text-shadow:
                    0 0 20px #00ffff,
                    0 0 30px #00ffff,
                    0 0 40px #00ffff,
                    0 0 50px #0088ff,
                    0 0 80px #0088ff,
                    0 0 100px rgba(0, 136, 255, 0.8);
            }
        }

        @keyframes neonGlowPink {
            0%, 100% {
                text-shadow:
                    0 0 10px #ff006e,
                    0 0 20px #ff006e,
                    0 0 30px #ff006e,
                    0 0 40px #ff3366,
                    0 0 70px #ff3366,
                    0 0 80px rgba(255, 51, 102, 0.5);
            }
            50% {
                text-shadow:
                    0 0 20px #ff006e,
                    0 0 30px #ff006e,
                    0 0 40px #ff006e,
                    0 0 50px #ff3366,
                    0 0 80px #ff3366,
                    0 0 100px rgba(255, 51, 102, 0.8);
            }
        }

        @keyframes boxGlow {
            0%, 100% {
                box-shadow:
                    0 0 20px rgba(0, 255, 255, 0.4),
                    0 0 40px rgba(0, 136, 255, 0.3),
                    0 0 60px rgba(255, 0, 110, 0.2),
                    inset 0 0 20px rgba(0, 255, 255, 0.1);
            }
            50% {
                box-shadow:
                    0 0 30px rgba(0, 255, 255, 0.6),
                    0 0 60px rgba(0, 136, 255, 0.4),
                    0 0 80px rgba(255, 0, 110, 0.3),
                    inset 0 0 30px rgba(0, 255, 255, 0.15);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        .center {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .card-simple {
            max-width: 900px;
            width: 100%;
            border: 3px solid;
            border-image: linear-gradient(135deg, #00ffff 0%, #ff006e 50%, #00ffff 100%) 1;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(26, 0, 51, 0.9) 100%);
            backdrop-filter: blur(20px);
            animation: boxGlow 3s ease-in-out infinite;
            position: relative;
        }

        .card-simple::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent 30%, rgba(0, 255, 255, 0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
            pointer-events: none;
        }

        .navbar {
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.95) 0%, rgba(26, 0, 51, 0.95) 100%) !important;
            border-bottom: 3px solid;
            border-image: linear-gradient(90deg, #00ffff 0%, #ff006e 100%) 1;
            backdrop-filter: blur(20px);
            position: relative;
            z-index: 100;
        }

        .navbar::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #00ffff, transparent);
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        .navbar-brand {
            animation: neonGlow 2s ease-in-out infinite;
            font-size: 1.5rem;
            letter-spacing: 2px;
            font-weight: 700;
        }

        h1, h2 {
            animation: neonGlowPink 2.5s ease-in-out infinite;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .feature-list li {
            margin-bottom: 12px;
            padding-left: 30px;
            color: #00ffff;
            position: relative;
            animation: fadeInUp 0.5s ease-out backwards;
            line-height: 1.6;
        }

        .feature-list li:nth-child(1) { animation-delay: 0.1s; }
        .feature-list li:nth-child(2) { animation-delay: 0.2s; }
        .feature-list li:nth-child(3) { animation-delay: 0.3s; }
        .feature-list li:nth-child(4) { animation-delay: 0.4s; }
        .feature-list li:nth-child(5) { animation-delay: 0.5s; }
        .feature-list li:nth-child(6) { animation-delay: 0.6s; }

        .feature-list li i {
            position: absolute;
            left: 0;
            color: #ff006e;
            animation: iconBounce 2s ease-in-out infinite;
        }

        @keyframes iconBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.95); }
        }

        .illustration-placeholder {
            background: linear-gradient(135deg, #667eea 0%, #ff006e 50%, #00ffff 100%);
            border-radius: 20px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            border: 3px solid #00ffff;
            box-shadow:
                0 0 30px rgba(0, 255, 255, 0.5),
                0 0 60px rgba(102, 126, 234, 0.3),
                inset 0 0 30px rgba(0, 255, 255, 0.15);
        }

        .illustration-placeholder::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2) 0%, transparent 60%);
            animation: shine 3s ease-in-out infinite;
        }

        @keyframes shine {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }

        .illustration-placeholder i {
            animation: float 4s ease-in-out infinite;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.5));
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-25px) scale(1.05); }
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #00ffff 100%);
            border: 2px solid #00ffff;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(102, 126, 234, 0.5), 0 0 30px rgba(0, 255, 255, 0.3);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #00ffff 0%, #667eea 100%);
            transform: translateY(-4px);
            box-shadow:
                0 0 30px rgba(0, 255, 255, 0.8),
                0 0 50px rgba(102, 126, 234, 0.6),
                0 0 70px rgba(0, 255, 136, 0.4);
            color: white;
        }

        .btn-outline-primary {
            border: 2px solid #ff006e;
            color: #ff006e;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 700;
            background: transparent;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-outline-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ff006e 0%, #ff3366 100%);
            z-index: -1;
            transition: left 0.3s;
        }

        .btn-outline-primary:hover {
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 0 30px rgba(255, 0, 110, 0.7), 0 0 50px rgba(255, 51, 102, 0.5);
        }

        .btn-outline-primary:hover::before {
            left: 0;
        }

        .btn-outline-light {
            border: 2px solid #00ffff;
            color: #00ffff;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .btn-outline-light:hover {
            background: #00ffff;
            color: #0a0e27;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.7);
            transform: translateY(-2px);
        }

        .btn-light {
            background: linear-gradient(135deg, #00ffff 0%, #00ff88 100%);
            border: none;
            color: #0a0e27;
            font-weight: 700;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(0, 255, 136, 0.8), 0 0 50px rgba(0, 255, 200, 0.5);
        }

        .system-info {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.15) 0%, rgba(255, 0, 110, 0.15) 100%);
            border: 2px solid rgba(0, 255, 255, 0.5);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }

        .quick-stats {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.15) 0%, rgba(255, 0, 110, 0.15) 100%);
            border: 2px solid rgba(0, 255, 255, 0.5);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }

        .quick-stats .col-4 div {
            color: #00ffff;
            text-shadow: 0 0 10px rgba(0, 255, 255, 0.7);
            font-weight: 700;
        }

        .badge {
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 0 10px rgba(40, 167, 69, 0.6);
        }

        .text-muted {
            color: #8892b0 !important;
        }

        p {
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            .center {
                padding: 10px;
            }
            .card-body {
                padding: 25px !important;
            }
            .btn-lg {
                width: 100%;
                margin-bottom: 10px;
            }
            .ms-3 {
                margin-left: 0 !important;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            h1, h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="fas fa-boxes me-2"></i>{{ config('app.name', 'Laravel Inventory') }}
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="center">
        <div class="card card-simple">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="h2 mb-3 fw-bold">Sistem Inventory Laravel</h1>
                        <p class="text-muted mb-4 fs-6">
                            Aplikasi manajemen inventori lengkap dengan teknologi terkini untuk mengelola produk, stok, dan laporan secara real-time dengan antarmuka yang intuitif.
                        </p>

                        <ul class="feature-list list-unstyled mb-4">
                            <li><i class="fas fa-cube"></i> Manajemen produk dan kategori</li>
                            <li><i class="fas fa-arrow-right-arrow-left"></i> Pencatatan stok masuk & keluar real-time</li>
                            <li><i class="fas fa-chart-bar"></i> Laporan stok dan aktivitas harian</li>
                            <li><i class="fas fa-bell"></i> Notifikasi stok menipis</li>
                            <li><i class="fas fa-dashboard"></i> Dashboard analitik lengkap</li>
                            <li><i class="fas fa-users"></i> Multi-user dengan role management</li>
                        </ul>

                        <div class="mt-4">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Masuk ke Sistem</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg ms-3">Daftar Akun Baru</a>
                                @endif
                            @else
                                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Dashboard</a>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg ms-3">Kelola Produk</a>
                            @endguest
                        </div>

                        <!-- Quick Stats (if available) -->
                        @auth
                            <div class="quick-stats mt-4">
                                <small class="text-muted">Statistik Singkat:</small>
                                <div class="row text-center mt-2">
                                    <div class="col-4">
                                        <div class="fw-bold">{{ Auth::user()->products_count ?? 0 }}</div>
                                        <small class="text-muted">Produk</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold">{{ Auth::user()->stock_movements_count ?? 0 }}</div>
                                        <small class="text-muted">Aktivitas</small>
                                    </div>
                                    <div class="col-4">
                                        <div class="fw-bold">{{ Auth::user()->low_stock_count ?? 0 }}</div>
                                        <small class="text-muted">Stok Rendah</small>
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>

                    <div class="col-md-6 text-center">
                        <!-- Illustration Placeholder -->
                        <div class="illustration-placeholder">
                            <div style="position: relative; z-index: 2;">
                                <i class="fas fa-boxes" style="font-size: 4rem; margin-bottom: 1rem; display: block;"></i>
                                <h4 class="mb-0" style="text-shadow: 0 0 20px rgba(0, 255, 255, 0.6);">Inventory Management</h4>
                                <p class="mb-0 opacity-75" style="text-shadow: 0 0 10px rgba(0, 255, 255, 0.4);">Sistem Terintegrasi</p>
                            </div>
                        </div>

                        <!-- System Info -->
                        <div class="system-info">
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block">Versi Sistem</small>
                                    <strong style="color: #00ffff; text-shadow: 0 0 10px rgba(0, 255, 255, 0.6);">v2.1.0</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Status</small>
                                    <span class="badge bg-success">Online</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer bg-transparent border-0 text-center py-3" style="border-top: 2px solid rgba(0, 255, 255, 0.3);">
                <small class="text-muted">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel Inventory') }}.
                    Dibangun dengan <span style="color: #ff006e;">♥</span> menggunakan Laravel & Bootstrap 5.
                </small>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                    this.style.transition = 'all 0.3s ease';
                });
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Animate elements on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease-out forwards';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.feature-list li').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
