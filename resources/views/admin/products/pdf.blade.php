<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Produk UMKM</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table thead {
            background-color: #667eea;
            color: white;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        .total-row {
            background-color: #e8eaf6 !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA PRODUK UMKM</h1>
        <p>Sistem Informasi Data Produk UMKM</p>
        <p>Tanggal Cetak: {{ date('d F Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">ID Produk</th>
                <th width="25%">Nama Produk</th>
                <th width="15%">Kategori</th>
                <th width="20%">Harga</th>
                <th width="20%">Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalHarga = 0;
            @endphp
            @foreach($products as $index => $product)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $product->id_produk }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->kategori }}</td>
                    <td style="text-align: right;">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td>{{ $product->created_at->format('d/m/Y') }}</td>
                </tr>
                @php
                    $totalHarga += $product->harga;
                @endphp
            @endforeach
            <tr class="total-row">
                <td colspan="4" style="text-align: right;"><strong>TOTAL</strong></td>
                <td colspan="2" style="text-align: right;"><strong>Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Total Produk: {{ $products->count() }} | Total Nilai: Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
        <p>Dicetak oleh: {{ session('user_name') }}</p>
    </div>
</body>
</html>
