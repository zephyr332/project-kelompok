<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cake;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // Total produk
        $totalProduk = Cake::count();

        // Total pesanan
        $totalPesanan = Order::count();

        // Total penghasilan
        $penghasilan = Order::sum('total_price');

        // Pesanan terbaru (LIMIT 5)
        $pesananTerbaru = Order::with('cake')
            ->latest()
            ->take(5)
            ->get();

        // Stok kue terbaru
        $stokKue = Cake::orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'penghasilan',
            'pesananTerbaru',
            'stokKue'
        ));
    }
}
