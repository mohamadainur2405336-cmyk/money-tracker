<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Menampilkan halaman daftar kategori
    public function index()
    {
        // Mengambil semua data kategori dari database
        $categories = Category::all(); 
        return view('categories.index', compact('categories'));
    }

    // 2. Menampilkan form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // 3. Menyimpan data kategori baru ke database
    public function store(Request $request)
    {
        // Validasi agar nama tidak boleh kosong
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Simpan ke database
        Category::create([
            'name' => $request->name,
        ]);

        // Pindah ke halaman daftar kategori + bawa notifikasi hijau
        return redirect('/categories')->with('success', 'Mantap! Kategori baru berhasil ditambahkan.');
    }
}