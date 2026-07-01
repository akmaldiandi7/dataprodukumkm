@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1><i class="fas fa-store"></i> Produk UMKM Indonesia</h1>
        <p>Dukung produk lokal, tingkatkan ekonomi Indonesia!</p>
        <a href="#produk" class="btn btn-custom btn-lg">
            <i class="fas fa-shopping-bag"></i> Lihat Produk
        </a>
    </div>
</section>

<!-- Tentang UMKM Section -->
<section class="section" id="tentang">
    <div class="container">
        <div class="section-title">
            <h2>Tentang UMKM Indonesia</h2>
            <p>Mengenal lebih dekat produk-produk lokal berkualitas</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="about-box text-center">
                    <i class="fas fa-handshake"></i>
                    <h4>Berkualitas</h4>
                    <p>Produk UMKM yang telah terseleksi dengan standar kualitas terbaik untuk kepuasan pelanggan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="about-box text-center">
                    <i class="fas fa-leaf"></i>
                    <h4>Ramah Lingkungan</h4>
                    <p>Mengutamakan bahan-bahan alami dan proses produksi yang ramah lingkungan.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="about-box text-center">
                    <i class="fas fa-heart"></i>
                    <h4>Buatan Lokal</h4>
                    <p>Mendukung ekonomi lokal dengan membeli produk asli buatan tangan pengrajin Indonesia.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Produk Terbaru Section -->
<section class="section bg-light" id="produk">
    <div class="container">
        <div class="section-title">
            <h2>Produk Terbaru</h2>
            <p>Pilihan produk UMKM berkualitas untuk Anda</p>
        </div>
        <div class="row">
            @forelse($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->nama_produk }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <span class="product-category">{{ $product->kategori }}</span>
                            <h5 class="card-title">{{ Str::limit($product->nama_produk, 30) }}</h5>
                            <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                            <p class="card-text text-muted">{{ Str::limit($product->deskripsi, 60) }}</p>
                            <a href="{{ route('produk.detail', $product->id) }}" class="btn btn-custom w-100">
                                <i class="fas fa-info-circle"></i> Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-inbox fa-5x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada produk tersedia</h4>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Kategori Section -->
<section class="section" id="kategori">
    <div class="container">
        <div class="section-title">
            <h2>Kategori Produk</h2>
            <p>Jelajahi produk berdasarkan kategori</p>
        </div>
        <div class="text-center">
            @foreach($categories as $category)
                <a href="#" class="category-badge">
                    <i class="fas fa-tag"></i> {{ $category->kategori }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-light">
    <div class="container text-center">
        <h2 class="mb-4">Ingin Menjual Produk UMKM Anda?</h2>
        <p class="lead mb-4">Bergabunglah dengan kami dan jangkau lebih banyak pelanggan</p>
        <a href="{{ route('login') }}" class="btn btn-custom btn-lg">
            <i class="fas fa-user-plus"></i> Daftar Sekarang
        </a>
    </div>
</section>
@endsection
