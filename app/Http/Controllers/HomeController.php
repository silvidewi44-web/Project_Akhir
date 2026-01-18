<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class HomeController extends Controller
{
    // Ambil semua produk, urutkan terbaru
    public function index(Request $request)
    {
        // Jika ada parameter 'search' tapi isinya kosong atau spasi doang
        if ($request->has('search') && trim($request->search) == '') {
            return redirect()->route('home');
        }

        // Mulai Query Produk
        $query = Product::with(['category', 'reviews.user']);

        // 1. Logika Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        // 2. Logika Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        // Ambil Semua Produk (Untuk List Utama)
        $products = $query->latest()->get();

        $query = Product::with(['category', 'reviews.user']);

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $category = $request->category;
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        // Ambil Semua Produk (Untuk List Utama)
        $products = $query->latest()->get();


        // --- 2. FITUR TAMBAHAN (Hanya tampil jika tidak sedang mencari/filter) ---
        $promoProducts = [];
        $bestSellers = [];

        if (!$request->has('search') && !$request->has('category')) {

            // A. PRODUK PROMO (Yang punya discount_price)
            $promoProducts = Product::whereNotNull('discount_price')
                ->where('discount_price', '>', 0)
                ->take(4) // Ambil 4 saja
                ->get();

            // B. PALING LARIS (Dihitung dari jumlah qty di order_items)
            // Pastikan Laravel versi 8 ke atas untuk pakai withSum
            $bestSellers = Product::withSum('orderItems', 'quantity')
                ->orderByDesc('order_items_sum_quantity')
                ->take(4)
                ->get();
        }

        $categories = \App\Models\Category::all();

        return view('frontend.home', compact('products', 'categories', 'promoProducts', 'bestSellers'));
    }

    public function orders(Request $request)
    {
        $query = Order::with(['orderItems.product'])
            ->where('user_id', Auth::id())
            ->latest();

        // LOGIKA FILTER TANGGAL
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('created_at', '>=', $request->start_date)
                  ->whereDate('created_at', '<=', $request->end_date);
        }

        $orders = $query->get();

        return view('frontend.orders', compact('orders'));
    }
    // Tampilkan Halaman Profil
    public function profile()
    {
        $user = Auth::user();
        return view('frontend.profile', compact('user'));
    }

    // Update Data Profil
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'address' => 'required|string|max:500',
            // Email biasanya tidak boleh diganti sembarangan, jadi kita skip validasi email unik disini
            // Password: jika diisi maka diganti, jika kosong biarkan
            'password' => 'nullable|min:8|confirmed', 
        ]);

        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        // Cek jika user ingin ganti password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        /** @var \App\Models\User $user */
        $user->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
    // FUNGSI BARU: Batalkan Pesanan
    public function cancelOrder($id)
    {
        // 1. Cari pesanan milik user yang sedang login
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        // 2. Pastikan statusnya masih 'pending'
        if ($order->status == 'pending') {
            
            // 3. Kembalikan Stok Barang (Looping item)
            foreach ($order->orderItems as $item) {
                $product = $item->product;
                $product->stock += $item->quantity; // Stok ditambah kembali
                $product->save();
            }

            // 4. Ubah status jadi cancelled
            $order->update(['status' => 'cancelled']);

            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan. Stok dikembalikan.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak bisa dibatalkan karena sudah diproses.');
    }

    // FUNGSI UPLOAD BUKTI BAYAR
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            // Buat nama file unik: bukti_ORDERID_TIMESTAMP.jpg
            $filename = 'bukti_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Simpan ke folder public/images/payments
            $file->move(public_path('images/payments'), $filename);

            // Simpan nama file ke database
            $order->update([
                'payment_proof' => $filename
            ]);

            return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Tunggu konfirmasi admin.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
    }
}
