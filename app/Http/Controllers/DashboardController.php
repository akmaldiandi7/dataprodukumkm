<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Product::distinct('kategori')->count('kategori');
        $totalValue = Product::sum('harga');
        $latestProducts = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProducts', 'totalCategories', 'totalValue', 'latestProducts'));
    }
}
