@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Detail Produk</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 text-center">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 class="img-fluid rounded shadow-sm">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                 style="height: 300px; border-radius: 10px;">
                                <div>
                                    <i class="fas fa-image fa-5x mb-3"></i>
                                    <p>Tidak ada gambar</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">ID Produk</th>
                                <td>: <strong>{{ $product->id_produk }}</strong></td>
                            </tr>
                            <tr>
                                <th>Nama Produk</th>
                                <td>: {{ $product->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: <span class="badge bg-info">{{ $product->kategori }}</span></td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: <h4 class="text-primary mb-0">Rp {{ number_format($product->harga, 0, ',', '.') }}</h4></td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>: {{ $product->deskripsi }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>: {{ $product->created_at->format('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diubah</th>
                                <td>: {{ $product->updated_at->format('d F Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="mt-4 d-flex gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button type="button" 
                                    class="btn btn-danger delete-btn" 
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->nama_produk }}">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Delete Product with SweetAlert2
        $('.delete-btn').on('click', function() {
            const productId = $(this).data('id');
            const productName = $(this).data('name');

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus produk "${productName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/products/${productId}`,
                        type: 'DELETE',
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "{{ route('products.index') }}";
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menghapus produk',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
