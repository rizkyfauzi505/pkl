<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Guru;

class LoginController extends Controller
{
    public function login()
    {
        return view('login'); // login.blade.php
    }

    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'nama_guru' => 'required',
            'password' => 'required',
        ]);

        // Pakai guard default (guru model)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'nama_guru' => 'Login gagal. Nama atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
