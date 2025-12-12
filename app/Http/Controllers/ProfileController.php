<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Asumsi Model User Anda bernama 'User'

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Profile pengguna yang sedang login.
     */
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    /**
     * Memperbarui data profile pengguna.
     */
    public function update(Request $request)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // 1. Validasi Data
        $rules = [
            'username' => 'required|string|max:255|unique:users,username,' . $user->id_pengguna . ',id_pengguna',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id_pengguna . ',id_pengguna',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ];

        $request->validate($rules);

        // 2. Update Data User
        $user->username = $request->username;
        $user->email = $request->email;

        // 3. Update Password (jika diisi)
        if ($request->new_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.'])->withInput();
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profile berhasil diperbarui!');
    }
}
