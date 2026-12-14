<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Tampilkan Daftar Kategori
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // 2. Tampilkan Form Tambah Kategori
    public function create()
    {
        return view('admin.categories.create');
    }

    // 3. Simpan Data Kategori ke Database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            // unique:nama_tabel,nama_kolom
            'name' => 'required|string|max:255|unique:categories,name', 
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori ini sudah ada, harap pilih nama lain!' // Pesan Error Custom (Opsional)
        ]);

        // Simpan ke database
        Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Kembali ke halaman index
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dibuat!');
    }

    // 4. Tampilkan Form Edit Kategori
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // 5. Update Data Kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            // Tambahkan ID kategori di belakang untuk pengecualian
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori ini sudah ada!'
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // 6. Hapus Kategori
    public function destroy(Category $category)
    {
        // Peringatan: Menghapus kategori akan menghapus semua menu di dalamnya
        // karena kita pakai onDelete('cascade') di database.
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}