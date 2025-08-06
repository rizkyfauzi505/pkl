<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MintaController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input permintaan barang
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
            'tanggal' => 'required|date',
            'status' => 'required|string|in:pending,approved,rejected',
        ]);

        // Simpan ke database (nanti setelah model dan DB siap)
        // Contoh jika model 'Permintaan' sudah ada:
        // Permintaan::create($request->all());

        // Kembali dengan pesan sukses
        return redirect()->back()->with('status', 'Barang berhasil diminta.');
    }
}
