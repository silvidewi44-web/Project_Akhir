<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Mulai Query Dasar
        $query = Category::latest();

        // 2. Cek apakah ada pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 3. Eksekusi
        $categories = $query->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Simpan ke Database
        Category::create([
            'name' => $request->name
        ]);

        // UBAH BAGIAN INI:
    return redirect()->route('categories.index')->with([
        'status' => 'success',   // Icon (success, error, warning, info)
        'title' => 'Berhasil!',  // Judul Popup
        'message' => 'Kategori berhasil ditambahkan!' // Pesan Utama
    ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name
        ]);

        // UBAH BAGIAN INI:
    return redirect()->route('categories.index')->with([
        'status' => 'success',   // Icon (success, error, warning, info)
        'title' => 'Berhasil!',  // Judul Popup
        'message' => 'Kategori berhasil diperbarui!' // Pesan Utama
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        // UBAH BAGIAN INI:
    return redirect()->route('categories.index')->with([
        'status' => 'success',   // Icon (success, error, warning, info)
        'title' => 'Berhasil!',  // Judul Popup
        'message' => 'Kategori berhasil dihapus!' // Pesan Utama
    ]);
    }
}
