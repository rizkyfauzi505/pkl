<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru; // pastikan model User di-import
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
         // dd($request->all());
        // Validasi input
        $request->validate([
            'nip' => 'required|string|max:255',
            'nama_guru' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,guru',
        ]);

        // Simpan user ke database
        Guru::create([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Redirect ke login (atau halaman lain)
        return redirect('/login')->with('success', 'Akun berhasil dibuat!');
    }
}
