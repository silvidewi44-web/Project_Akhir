<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Query dasar: Ambil pesanan delivered beserta detail item & produknya
        // Kita butuh 'orderItems.product' untuk mengambil 'price' (harga beli)
        $query = Order::with(['user', 'orderItems.product'])
            ->where('status', 'delivered');

        // Filter Tanggal
        if ($startDate && $endDate) {
            $query->whereDate('created_at', '>=', $startDate)
                  ->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->latest()->get();

        // --- HITUNG LABA RUGI ---
        $totalOmset = 0;
        $totalModal = 0;

        foreach ($orders as $order) {
            // 1. Tambah ke Total Omset
            $totalOmset += $order->total_amount;

            // 2. Hitung Modal per Item di order ini
            foreach ($order->orderItems as $item) {
                // Rumus: Harga Beli (dari tabel product) x Jumlah yang dibeli
                // Pastikan kolom 'price' di tabel products terisi
                if($item->product) {
                    $totalModal += ($item->product->price * $item->quantity);
                }
            }
        }

        // 3. Hitung Laba Bersih
        $totalProfit = $totalOmset - $totalModal;

        return view('admin.reports.index', compact(
            'orders', 
            'totalOmset', 
            'totalModal', 
            'totalProfit', 
            'startDate', 
            'endDate'
        ));
    }
}