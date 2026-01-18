<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Pendapatan (Hanya dari pesanan 'delivered')
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');

        // 2. Hitung Pesanan Pending (Butuh diproses segera)
        $pendingOrders = Order::where('status', 'pending')->count();

        // 3. Hitung Total Produk & Pelanggan
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();

        // 4. Ambil 5 Transaksi Terbaru
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalRevenue', 
            'pendingOrders', 
            'totalProducts', 
            'totalCustomers',
            'recentOrders'
        ));
    }
}
