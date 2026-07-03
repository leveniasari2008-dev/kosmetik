<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk   = Produk::count();
        $totalStok     = Produk::sum('stok');
        $stokMenipis   = Produk::where('stok', '<=', 5)->count();

        $produkTerbaru = Produk::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalKategori',
            'totalProduk',
            'totalStok',
            'stokMenipis',
            'produkTerbaru'
        ));
    }
}