@extends('layouts.app')

@section('title', $product->nama_produk)

@section('content')
<!-- Breadcrumb -->
<section class="bg-light py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->nama_produk }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                @if($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}" 
                         class="img-fluid rounded shadow" 
                         alt="{{ $product->nama_produk }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" 
                         style="height: 500px;">
                        <div class="text-center">
                            <i class="fas fa-image fa-5x mb-3"></i>
                            <p>Tidak ada gambar</p>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-md-6">
                <span class="product-category">{{ $product->kategori }}</span>
                <h1 class="mt-3 mb-3">{{ $product->nama_produk }}</h1>
                <h2 class="text-primary mb-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</h2>
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-info-circle"></i> Deskripsi Produk</h5>
                        <p class="card-text">{{ $product->deskripsi }}</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-list"></i> Detail Produk</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">ID Produk</th>
                                <td>: {{ $product->id_produk }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: {{ $product->kategori }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Ditambahkan</th>
                                <td>: {{ $product->created_at->format('d F Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="https://wa.me/6285179867919?text=Halo, saya tertarik dengan produk {{ $product->nama_produk }}" 
                       class="btn btn-success btn-lg" 
                       target="_blank">
                        <i class="fab fa-whatsapp"></i> Hubungi Penjual
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="section bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Produk Lainnya</h2>
            <p>Produk serupa yang mungkin Anda sukai</p>
        </div>
        <div class="row">
            @php
                $relatedProducts = \App\Models\Product::where('kategori', $product->kategori)
                    ->where('id', '!=', $product->id)
                    ->take(4)
                    ->get();
            @endphp

            @forelse($relatedProducts as $related)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card product-card">
                        @if($related->gambar)
                            <img src="{{ asset('storage/' . $related->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $related->nama_produk }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                 style="height: 250px;">
                                <i class="fas fa-image fa-3x"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <span class="product-category">{{ $related->kategori }}</span>
                            <h5 class="card-title">{{ Str::limit($related->nama_produk, 30) }}</h5>
                            <p class="product-price">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                            <a href="{{ route('produk.detail', $related->id) }}" class="btn btn-custom w-100">
                                <i class="fas fa-info-circle"></i> Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada produk terkait</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
