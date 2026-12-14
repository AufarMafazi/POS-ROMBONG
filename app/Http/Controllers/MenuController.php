<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // 1. Tampilkan Daftar Menu
    public function index()
    {
        // Ambil data menu beserta nama kategorinya (Eager Loading)
        $menus = Menu::with('category')->get();
        return view('admin.menus.index', compact('menus'));
    }

    // 2. Tampilkan Form Tambah Menu
    public function create()
    {
        // Kita butuh data kategori untuk dropdown pilihan
        $categories = Category::all();
        return view('admin.menus.create', compact('categories'));
    }

    // 3. Simpan Menu ke Database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            // Cek unik di tabel menus kolom name
            'name' => 'required|string|max:255|unique:menus,name', 
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Menu dengan nama ini sudah ada!'
        ]);

        // Logika Upload Foto
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-images', 'public');
        }

        // Simpan ke database
        Menu::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 4. Tampilkan Form Edit
    public function edit(Menu $menu)
    {
        $categories = Category::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    // 5. Update Data ke Database
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            // Abaikan ID menu yang sedang diedit
            'name' => 'required|string|max:255|unique:menus,name,' . $menu->id, 
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Menu dengan nama ini sudah ada!'
        ]);

        // Cek apakah user upload foto baru?
        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada
            if ($menu->image && Storage::exists('public/' . $menu->image)) {
                Storage::delete('public/' . $menu->image);
            }
            // Simpan foto baru
            $imagePath = $request->file('image')->store('menu-images', 'public');
        } else {
            // Kalau tidak upload foto baru, pakai foto lama
            $imagePath = $menu->image;
        }

        $menu->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 6. Hapus Menu
    public function destroy(Menu $menu)
    {
        // Hapus foto dari folder storage biar gak nyampah
        if ($menu->image && Storage::exists('public/' . $menu->image)) {
            Storage::delete('public/' . $menu->image);
        }

        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu berhasil dihapus!');
    }
}