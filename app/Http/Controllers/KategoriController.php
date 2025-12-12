<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // READ (Index)
    public function index()
    {
        $kategoris = Kategori::all();
        // Pastikan nama folder dan file sesuai: resources/views/kategori/index.blade.php
        return view('kategori.index', compact('kategoris'));
    }

    // CREATE (Form)
    public function create()
    {
        // Pastikan nama folder dan file sesuai: resources/views/kategori/create.blade.php
        return view('kategori.create');
    }

    // CREATE (Store)
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:tb_kategori,nama_kategori|max:255',
        ]);

        Kategori::create($request->all());

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // EDIT (Form)
    public function edit(Kategori $kategori)
    {
    // Memuat view edit dan mengirimkan objek $kategori
    return view('kategori.edit', compact('kategori'));
    }

    // EDIT (Update)
    public function update(Request $request, Kategori $kategori)
{
    $request->validate([
        // Memastikan nama kategori unik, kecuali untuk kategori itu sendiri.
        'nama_kategori' => 'required|unique:tb_kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori|max:255',
    ]);

    $kategori->update($request->all());

    return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
}

    // DELETE
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
