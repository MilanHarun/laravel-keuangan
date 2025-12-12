<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // READ (Index)
    public function index()
    {
        $transaksis = Transaksi::orderBy('tgl_transaksi', 'desc')->get();
        // Pastikan nama folder dan file sesuai: resources/views/transaksi/index.blade.php
        return view('transaksi.index', compact('transaksis'));
    }

    // CREATE (Form)
    public function create()
    {
        $kategoris = Kategori::all();
        // Pastikan nama folder dan file sesuai: resources/views/transaksi/create.blade.php
        return view('transaksi.create', compact('kategoris'));
    }

    // CREATE (Store)
    public function store(Request $request)
    {
        $request->validate([
            'tgl_transaksi' => 'required|date',
            'kategori' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'jenis_transaksi' => 'required|in:Masuk,Keluar',
            'nominal' => 'required|integer|min:1',
        ]);

        Transaksi::create($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // EDIT (Form)
    public function edit(Transaksi $transaksi)
    {
        $kategoris = Kategori::all();
        // Pastikan nama folder dan file sesuai: resources/views/transaksi/edit.blade.php
        return view('transaksi.edit', compact('transaksi', 'kategoris'));
    }

    // EDIT (Update)
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'tgl_transaksi' => 'required|date',
            'kategori' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
            'jenis_transaksi' => 'required|in:Masuk,Keluar',
            'nominal' => 'required|integer|min:1',
        ]);

        $transaksi->update($request->all());

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    // DELETE
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
