<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\support\facades\File;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Mulai Query
        $query = Product::with('category')->latest();

        // LOGIKA PENCARIAN
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $products = $query->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'discount_price' => 'nullable|numeric|lt:selling_price', // Sudah ada, aman.
            'stock' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Logika Upload Gambar
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
            $validatedData['image'] = $imageName;
        }

        Product::create($validatedData);

        return redirect()->route('products.index')->with([
            'status' => 'success',
            'title' => 'Berhasil!',
            'message' => 'Produk berhasil ditambahkan!'
        ]);
    }

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // --- BAGIAN INI SAYA TAMBAHKAN discount_price ---
        $validatedData = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'discount_price' => 'nullable|numeric|lt:selling_price', // <--- TAMBAHAN BARU
            'stock' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Cek jika ada upload gambar baru
        if ($request->hasFile('image')) {
            if ($product->image && File::exists(public_path('images/products/' . $product->image))) {
                File::delete(public_path('images/products/' . $product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName);
            $validatedData['image'] = $imageName;
        }

        $product->update($validatedData);

        return redirect()->route('products.index')->with([
            'status' => 'success',
            'title' => 'Berhasil!',
            'message' => 'Produk berhasil diperbarui!'
        ]);
    }

    public function destroy(Product $product)
    {
        if ($product->image && File::exists(public_path('images/products/' . $product->image))) {
            File::delete(public_path('images/products/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')->with([
            'status' => 'success',
            'title' => 'Berhasil!',
            'message' => 'Produk berhasil dihapus!'
        ]);
    }

    public function addStock(Request $request, $id)
    {
        $request->validate([
            'stock_in' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        // Menambahkan stok lama dengan input baru
        $product->increment('stock', $request->stock_in);

        return redirect()->back()->with([
            'status' => 'success',
            'title' => 'Stok Bertambah!',
            'message' => 'Berhasil menambahkan ' . $request->stock_in . ' unit ke ' . $product->name
        ]);
    }

    public function updateDiscount(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Jika tombol "Hapus Diskon" ditekan (dikirim value 0 atau null)
        if ($request->has('remove_discount')) {
            $product->update(['discount_price' => 0]);
            return back()->with('success', 'Promo dinonaktifkan.');
        }

        // Validasi harga diskon tidak boleh lebih mahal dari harga asli
        $request->validate([
            'discount_price' => 'required|numeric|min:1|lt:'.$product->selling_price,
        ], [
            'discount_price.lt' => 'Harga diskon harus lebih murah dari harga jual asli!',
        ]);

        $product->update(['discount_price' => $request->discount_price]);

        return back()->with('success', 'Harga promo berhasil diset!');
    }
}
