<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        $totalPenjualan = Penjualan::count();
        $totalPendapatan = Penjualan::sum('total_harga');
        
        $penjualanTerbaru = Penjualan::with(['produk', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalKategori',
            'totalProduk',
            'totalPenjualan',
            'totalPendapatan',
            'penjualanTerbaru'
        ));
    }
}
