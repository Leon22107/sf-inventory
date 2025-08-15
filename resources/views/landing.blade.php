@extends('layout.land')

@section('header')
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-indigo-600">InventoryApp</h1>
        <nav>
            <a href="/login" class="text-gray-600 hover:text-indigo-600 mx-2">Login</a>
        </nav>
    </div>
@endsection

@section('content')
    @if(session('error'))
        <div style="color:red;">{{ session('error') }}</div>
    @endif

    <section class="bg-indigo-600 text-white py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h2 class="text-4xl font-bold mb-4">Selamat Datang di Sistem Inventory</h2>
            <p class="text-lg mb-6">Kelola stok barang, produksi, dan laporan secara efisien dalam satu sistem.</p>
            <a href="/login" class="btn-primary btn">Masuk Sekarang</a>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-indigo-600 text-4xl mb-4">📦</div>
                    <h3 class="font-bold text-xl mb-2">Manajemen Stok</h3>
                    <p>Input, update, dan lacak stok barang secara real-time.</p>
                </div>
                <div>
                    <div class="text-indigo-600 text-4xl mb-4">🏭</div>
                    <h3 class="font-bold text-xl mb-2">Produksi Terintegrasi</h3>
                    <p>Catat pengolahan barang mentah ke barang jadi secara otomatis.</p>
                </div>
                <div>
                    <div class="text-indigo-600 text-4xl mb-4">📊</div>
                    <h3 class="font-bold text-xl mb-2">Laporan Lengkap</h3>
                    <p>Analisis dan laporan lengkap untuk pengambilan keputusan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t py-6 text-center text-sm text-gray-500">
        {{ date('Y') }} InventoryApp. All rights reserved.
    </footer>
@endsection