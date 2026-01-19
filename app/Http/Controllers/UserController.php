<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Userr;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. LIHAT DAFTAR USER
    public function index()
    {
        // Ambil semua user urut abjad
        $users = Userr::orderBy('nama_user', 'asc')->get();
        return view('master_user.master_user', compact('users'));
    }

    // 2. FORM TAMBAH USER
    public function create()
    {
        return view('master_user.create');
    }

    // 3. SIMPAN USER BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string|max:100',
            'username'  => 'required|unique:tbl_user,username', // Cek biar gak kembar
            'password'  => 'required|min:4',
            'role_user' => 'required',
        ]);

        Userr::create([
            'nama_user'   => $request->nama_user,
            'username'    => $request->username,
            'passwd_user' => $request->password, // Password di-enkripsi aman
            'role_user'   => $request->role_user,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    // 4. HAPUS USER
    public function destroy($id)
    {
        $user = Userr::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User dihapus.');
    }
}