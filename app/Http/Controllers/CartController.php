<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_id = Auth::id();
        $carts = Cart::with('product')->where('user_id', $user_id)->get();

        // HAPUS bagian pengambilan $addresses dari UserAddress

        // Hitung total harga
        $total_bayar = 0;
        foreach ($carts as $cart) {
            $total_bayar += ($cart->product->selling_price * $cart->quantity);
        }

        // Hapus 'addresses' dari compact
        return view('frontend.cart', compact('carts', 'total_bayar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function addToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu untuk belanja!');
        }

        $product = Product::find($id);
        $qty = $request->input('quantity', 1);

        // Cek stok
        if ($product->stock < $qty) {
            return redirect()->back()->with('error', 'Stok barang tidak mencukupi!');
        }

        $existingCart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($existingCart) {
            if (($existingCart->quantity + $qty) > $product->stock) {
                return redirect()->back()->with('error', 'Stok barang tidak mencukupi!');
            }
            $existingCart->quantity += $qty;
            $existingCart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'quantity' => $qty
            ]);
        }

        // --- LOGIKA BARU DISINI ---
        // Jika tombol yang ditekan adalah "Beli Langsung"
        if ($request->input('action') == 'buy_now') {
            // PERUBAHAN DISINI: Tambahkan with('checkout_now', true)
            return redirect()->route('cart.index')->with('checkout_now', true);
        }

        // Jika tombol biasa (Masukkan Keranjang)
        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }

  public function checkout(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
        ]);

        DB::transaction(function () use ($request) {
            $user_id = Auth::id();
            $carts = Cart::where('user_id', $user_id)->get();

            // --- PERBAIKAN DI SINI ---
            $total_amount = 0;
            foreach ($carts as $cart) {
                // Cek dulu: Kalau ada harga diskon (> 0), pakai diskon. Kalau gak ada, pakai harga asli.
                $price = $cart->product->discount_price > 0 
                            ? $cart->product->discount_price 
                            : $cart->product->selling_price;
                
                // Kalikan harga yang SUDAH BENAR dengan quantity
                $total_amount += ($price * $cart->quantity);
            }
            // -------------------------

            // Buat Order
            $order = Order::create([
                'user_id' => $user_id,
                'total_amount' => $total_amount, // Sekarang totalnya sudah sesuai harga promo
                'address' => $request->address,
                'phone' => $request->phone,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
            ]);

            foreach ($carts as $cart) {
                // Logic ini sudah benar, kita pakai lagi variabel $price biar rapi
                $price = $cart->product->discount_price > 0 
                            ? $cart->product->discount_price 
                            : $cart->product->selling_price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'subtotal' => $price * $cart->quantity,
                ]);

                $product = $cart->product;
                $product->stock -= $cart->quantity;
                $product->save();
            }
            Cart::where('user_id', $user_id)->delete();
        });

        return redirect()->route('orders')->with([
            'success' => 'Pesanan berhasil dibuat! Silakan cek status atau upload bukti bayar.',
            'title' => 'Berhasil'
        ]);
    }}