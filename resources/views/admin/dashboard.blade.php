@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Stat Card 1 -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card" style="border-left-color: #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Total Produk</div>
                        <h2 class="mb-0">{{ $totalProducts }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-box fa-3x text-primary opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card" style="border-left-color: #28a745;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Total Kategori</div>
                        <h2 class="mb-0">{{ $totalCategories }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-tags fa-3x text-success opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card" style="border-left-color: #ffc107;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Total Nilai Produk</div>
                        <h5 class="mb-0">Rp {{ number_format($totalValue, 0, ',', '.') }}</h5>
                    </div>
                    <div>
                        <i class="fas fa-money-bill-wave fa-3x text-warning opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card" style="border-left-color: #dc3545;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small mb-1">Produk Terbaru</div>
                        <h2 class="mb-0">{{ $latestProducts->count() }}</h2>
                    </div>
                    <div>
                        <i class="fas fa-star fa-3x text-danger opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-boxes"></i> Produk Terbaru</h5>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-eye"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="80">Gambar</th>
                                <th>ID Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestProducts as $product)
                                <tr>
                                    <td>
                                        @if($product->gambar)
                                            <img src="{{ asset('storage/' . $product->gambar) }}" 
                                                 alt="{{ $product->nama_produk }}" 
                                                 class="img-thumbnail"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px; border-radius: 5px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $product->id_produk }}</td>
                                    <td>{{ $product->nama_produk }}</td>
                                    <td><span class="badge bg-info">{{ $product->kategori }}</span></td>
                                    <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td>{{ $product->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        Belum ada produk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('products.create') }}" class="btn btn-lg btn-outline-primary w-100">
                            <i class="fas fa-plus-circle fa-2x d-block mb-2"></i>
                            Tambah Produk
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('products.index') }}" class="btn btn-lg btn-outline-success w-100">
                            <i class="fas fa-list fa-2x d-block mb-2"></i>
                            Lihat Produk
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('products.export.pdf') }}" class="btn btn-lg btn-outline-danger w-100">
                            <i class="fas fa-file-pdf fa-2x d-block mb-2"></i>
                            Export PDF
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-lg btn-outline-info w-100">
                            <i class="fas fa-eye fa-2x d-block mb-2"></i>
                            Lihat Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
