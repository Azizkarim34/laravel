@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-8 py-12">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-5xl font-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-blue-100 mt-3 text-lg">Kelola inventori Anda dengan efisien dan real-time</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-8 py-12">
        <!-- Stats Grid -->
        <div class="grid md:grid-cols-4 gap-6 mb-12">
            <!-- Total Produk -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 hover:border-blue-500 transition group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Total Produk</p>
                        <h3 class="text-4xl font-bold mt-2">1,234</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center text-2xl group-hover:bg-blue-500/30 transition">
                        📦
                    </div>
                </div>
                <p class="text-green-400 text-sm font-medium">↑ 12% dari bulan lalu</p>
            </div>

            <!-- Stok Rendah -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 hover:border-orange-500 transition group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Stok Rendah</p>
                        <h3 class="text-4xl font-bold mt-2">23</h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-500/20 rounded-lg flex items-center justify-center text-2xl group-hover:bg-orange-500/30 transition">
                        ⚠️
                    </div>
                </div>
                <p class="text-orange-400 text-sm font-medium">Perlu reorder segera</p>
            </div>

            <!-- Total Nilai -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 hover:border-purple-500 transition group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Nilai Inventori</p>
                        <h3 class="text-4xl font-bold mt-2">Rp 50M</h3>
                    </div>
                    <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center text-2xl group-hover:bg-purple-500/30 transition">
                        💰
                    </div>
                </div>
                <p class="text-purple-400 text-sm font-medium">Peningkatan 5.2%</p>
            </div>

            <!-- Transaksi Hari Ini -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 hover:border-green-500 transition group">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-slate-400 text-sm font-medium">Transaksi Hari Ini</p>
                        <h3 class="text-4xl font-bold mt-2">45</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center text-2xl group-hover:bg-green-500/30 transition">
                        📈
                    </div>
                </div>
                <p class="text-green-400 text-sm font-medium">↑ 8 dari kemarin</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6">Aksi Cepat</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <a href="#" class="group bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl p-8 hover:from-blue-700 hover:to-blue-800 transition transform hover:scale-105 hover:shadow-xl hover:shadow-blue-500/30">
                    <div class="text-5xl mb-4 group-hover:scale-125 transition">➕</div>
                    <h3 class="text-xl font-bold mb-2">Tambah Produk</h3>
                    <p class="text-blue-100 text-sm">Tambahkan item baru ke inventori Anda</p>
                </a>

                <a href="#" class="group bg-gradient-to-br from-cyan-600 to-cyan-700 rounded-xl p-8 hover:from-cyan-700 hover:to-cyan-800 transition transform hover:scale-105 hover:shadow-xl hover:shadow-cyan-500/30">
                    <div class="text-5xl mb-4 group-hover:scale-125 transition">📋</div>
                    <h3 class="text-xl font-bold mb-2">Lihat Semua Stok</h3>
                    <p class="text-cyan-100 text-sm">Kelola dan pantau seluruh inventori</p>
                </a>

                <a href="#" class="group bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl p-8 hover:from-purple-700 hover:to-purple-800 transition transform hover:scale-105 hover:shadow-xl hover:shadow-purple-500/30">
                    <div class="text-5xl mb-4 group-hover:scale-125 transition">📊</div>
                    <h3 class="text-xl font-bold mb-2">Laporan & Analitik</h3>
                    <p class="text-purple-100 text-sm">Lihat laporan penjualan dan stok</p>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Stok Rendah -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold">⚠️ Produk Stok Rendah</h3>
                    <a href="#" class="text-blue-400 hover:text-blue-300 text-sm font-medium">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-700">
                        <div>
                            <p class="font-semibold">Laptop Asus X415</p>
                            <p class="text-slate-400 text-sm">Stok tersisa: 2 unit</p>
                        </div>
                        <button class="px-4 py-2 bg-orange-500/20 hover:bg-orange-500/30 text-orange-400 rounded-lg transition">Reorder</button>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-700">
                        <div>
                            <p class="font-semibold">Mouse Logitech</p>
                            <p class="text-slate-400 text-sm">Stok tersisa: 5 unit</p>
                        </div>
                        <button class="px-4 py-2 bg-orange-500/20 hover:bg-orange-500/30 text-orange-400 rounded-lg transition">Reorder</button>
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-semibold">Keyboard Mekanik</p>
                            <p class="text-slate-400 text-sm">Stok tersisa: 3 unit</p>
                        </div>
                        <button class="px-4 py-2 bg-orange-500/20 hover:bg-orange-500/30 text-orange-400 rounded-lg transition">Reorder</button>
                    </div>
                </div>
            </div>

            <!-- Activity Log -->
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold">📝 Aktivitas Terbaru</h3>
                    <a href="#" class="text-blue-400 hover:text-blue-300 text-sm font-medium">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                    <div class="flex items-start gap-4 pb-4 border-b border-slate-700">
                        <div class="w-2 h-2 bg-green-400 rounded-full mt-2"></div>
                        <div>
                            <p class="font-semibold">Pembelian produk baru</p>
                            <p class="text-slate-400 text-sm">+50 unit Laptop Asus</p>
                            <p class="text-slate-500 text-xs mt-1">2 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4 pb-4 border-b border-slate-700">
                        <div class="w-2 h-2 bg-blue-400 rounded-full mt-2"></div>
                        <div>
                            <p class="font-semibold">Penjualan produk</p>
                            <p class="text-slate-400 text-sm">-3 unit Mouse Logitech</p>
                            <p class="text-slate-500 text-xs mt-1">5 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-2 h-2 bg-purple-400 rounded-full mt-2"></div>
                        <div>
                            <p class="font-semibold">Update harga</p>
                            <p class="text-slate-400 text-sm">Keyboard Mekanik harga diubah</p>
                            <p class="text-slate-500 text-xs mt-1">1 hari yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .bg-gradient-to-br {
        animation: fadeIn 0.5s ease;
    }
</style>
@endsection